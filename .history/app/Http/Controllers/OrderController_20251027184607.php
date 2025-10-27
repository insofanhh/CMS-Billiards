<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TablesBilliard;
use App\Models\Order;
use App\Models\PriceRate;
use App\Models\OrderStatus;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewOrderNotification;
use App\Notifications\ServiceAddedNotification;
use App\Events\OrderStatusChanged;

class OrderController extends Controller
{
    public function showTableOrder($tableCode)
    {
        $table = TablesBilliard::where('code', $tableCode)->firstOrFail();
        
        // Kiểm tra bàn có đang được sử dụng không
        $activeOrder = $table->orders()
            ->whereIn('status', ['pending', 'active', 'in_progress'])
            ->first();
        
        if ($activeOrder) {
            return view('order.table-in-use', compact('table', 'activeOrder'));
        }
        
        $services = Service::where('active', true)->get();
        
        return view('order.create', compact('table', 'services'));
    }
    
    public function createOrder(Request $request, $tableCode)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'services' => 'array',
            'services.*.id' => 'exists:services,id',
            'services.*.quantity' => 'integer|min:0',
        ]);
        
        $table = TablesBilliard::where('code', $tableCode)->firstOrFail();
        
        // Kiểm tra lại bàn có trống không
        $activeOrder = $table->orders()
            ->whereIn('status', ['pending', 'active', 'in_progress'])
            ->first();
            
        if ($activeOrder) {
            return redirect()->back()->with('error', 'Bàn này đang được sử dụng!');
        }
        
        // Tự động lấy giá theo loại bàn
        $priceRate = $table->typeTable->priceRates()->first();
        if (!$priceRate) {
            return redirect()->back()->with('error', 'Chưa có giá được thiết lập cho loại bàn này!');
        }

        DB::beginTransaction();
        try {
            // Tạo đơn hàng
            $order = Order::create([
                'user_id' => 1, // Tạm thời dùng user ID 1, sau này có thể tạo user guest
                'table_id' => $table->id,
                'price_rate_id' => $priceRate->id,
                'status' => 'pending',
                'order_status_id' => OrderStatus::where('name', 'Chờ xác nhận')->first()?->id,
                'notes' => "Khách hàng: {$request->customer_name}, SĐT: {$request->customer_phone}",
            ]);
            
            // Thêm dịch vụ nếu có
            if ($request->services) {
                foreach ($request->services as $serviceData) {
                    // Chỉ tạo OrderItem khi quantity > 0 và service tồn tại
                    if (isset($serviceData['id']) && isset($serviceData['quantity']) && $serviceData['quantity'] > 0) {
                        $service = Service::find($serviceData['id']);
                        if ($service) {
                            $order->orderItems()->create([
                                'service_id' => $service->id,
                                'qty' => $serviceData['quantity'],
                                'unit_price' => $service->price,
                                'total_price' => $service->price * $serviceData['quantity'],
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            
            // Gửi thông báo cho admin
            $this->notifyAdmins($order);
            
            return view('order.success', compact('order', 'table'));
            
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
    
    public function startPlaying(Order $order)
    {
        // Kiểm tra order có thể bắt đầu chơi không
        $canStart = in_array($order->orderStatus?->name, ['Chờ xác nhận', 'Đã xác nhận']) || 
                   in_array($order->status, ['pending', 'active']);
        
        if (!$canStart) {
            return response()->json(['error' => 'Không thể bắt đầu chơi với trạng thái hiện tại'], 400);
        }
        
        $order->startPlaying();
        
        // Broadcast event
        broadcast(new OrderStatusChanged($order))->toOthers();
        
        return response()->json(['success' => true, 'message' => 'Đã bắt đầu tính giờ chơi']);
    }
    
    public function finishPlaying(Order $order)
    {
        if ($order->status !== 'in_progress') {
            return response()->json(['error' => 'Đơn hàng không trong trạng thái chơi'], 400);
        }
        
        $order->finishPlaying();
        
        // Broadcast event
        broadcast(new OrderStatusChanged($order))->toOthers();
        
        return response()->json([
            'success' => true, 
            'message' => 'Đã kết thúc chơi',
            'total_amount' => $order->total_paid
        ]);
    }
    
    public function addService(Request $request, Order $order)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Kiểm tra order có đang active hoặc in_progress không
            if (!in_array($order->status, ['active', 'in_progress'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể thêm dịch vụ cho đơn hàng này'
                ], 400);
            }

            $service = Service::findOrFail($request->service_id);
            
            // Kiểm tra xem đã có service này chưa
            $existingOrderItem = $order->orderItems()
                ->where('service_id', $service->id)
                ->first();

            if ($existingOrderItem) {
                // Cập nhật quantity
                $existingOrderItem->qty += $request->quantity;
                $existingOrderItem->total_price = $existingOrderItem->unit_price * $existingOrderItem->qty;
                $existingOrderItem->save();
            } else {
                // Tạo mới
                $order->orderItems()->create([
                    'service_id' => $service->id,
                    'qty' => $request->quantity,
                    'unit_price' => $service->price,
                    'total_price' => $service->price * $request->quantity,
                ]);
            }

            DB::commit();

            // Broadcast service update
            broadcast(new OrderStatusChanged($order))->toOthers();
            
            // Gửi notification cho admin khi có dịch vụ mới
            $this->notifyAdminsAboutService($order, $service, $request->quantity);

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm dịch vụ thành công',
                'service_name' => $service->name,
                'quantity' => $request->quantity
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Lỗi thêm dịch vụ: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function showBill(Order $order)
    {
        // Kiểm tra order đã hoàn thành chưa
        if ($order->status !== 'completed') {
            return redirect()->back()->with('error', 'Đơn hàng chưa hoàn thành');
        }

        // Sử dụng giá trị đã được tính toán từ model
        $durationInMinutes = $order->total_play_time_minutes ?? 0;
        
        // Tính lại để đảm bảo chính xác
        $playingCost = 0;
        if ($order->start_at && $order->end_at && $order->priceRate) {
            $durationInMinutes = $order->start_at->diffInMinutes($order->end_at);
            
            // Tính theo phút đầu tiên cũng được tính
            $minutes = $durationInMinutes > 0 ? max(1, $durationInMinutes) : 1;
            $hours = $minutes / 60;
            $playingCost = $hours * $order->priceRate->price_per_hour;
        }

        $servicesCost = $order->orderItems->sum('total_price');
        $totalAmount = $order->total_paid ?? ($playingCost + $servicesCost);

        return view('order.bill', compact('order', 'playingCost', 'servicesCost', 'totalAmount', 'durationInMinutes'));
    }

    public function getOrderServices(Order $order)
    {
        try {
            $services = $order->orderItems()->with('service')->get()->map(function ($item) {
                return [
                    'service_name' => $item->service->name,
                    'qty' => $item->qty,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->total_price,
                ];
            });

            return response()->json([
                'success' => true,
                'services' => $services
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function regenerateQR(TablesBilliard $table)
    {
        try {
            $table->qr_code = $table->generateQRCode();
            $table->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã tạo lại mã QR thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function notifyAdmins(Order $order)
    {
        try {
            // Lấy tất cả admin users (có thể tùy chỉnh logic này)
            $admins = User::whereHas('roles', function($query) {
                $query->where('name', 'super_admin')
                      ->orWhere('name', 'admin');
            })->get();
            
            // Nếu không có admin với role, lấy user đầu tiên làm fallback
            if ($admins->isEmpty()) {
                $admins = User::take(1)->get();
            }
            
            // Gửi thông báo database cho từng admin
            foreach ($admins as $admin) {
                $admin->notify(new NewOrderNotification($order));
            }
            
            // Gửi thông báo Filament realtime (nếu có admin đang online)
            if ($admins->isNotEmpty()) {
                NewOrderNotification::sendFilamentNotification($order);
            }
            
        } catch (\Exception $e) {
            // Log lỗi nhưng không làm gián đoạn flow chính
            Log::error('Lỗi gửi thông báo admin: ' . $e->getMessage());
        }
    }

    private function notifyAdminsAboutService(Order $order, Service $service, int $quantity): void
    {
        try {
            // Lấy tất cả admin users
            $admins = User::with('roles')->whereHas('roles', function($query) {
                $query->where('name', 'super_admin')
                      ->orWhere('name', 'admin');
            })->get();
            
            // Nếu không có admin với role, lấy user đầu tiên làm fallback
            if ($admins->isEmpty()) {
                $admins = User::take(1)->get();
            }
            
            // Gửi thông báo database cho từng admin
            foreach ($admins as $admin) {
                $admin->notify(new ServiceAddedNotification($order, $service, $quantity));
            }
            
        } catch (\Exception $e) {
            // Log lỗi nhưng không làm gián đoạn flow chính
            Log::error('Lỗi gửi thông báo admin về dịch vụ: ' . $e->getMessage());
        }
    }
}
