<?php

namespace App\Http\Controllers;

use App\Models\TablesBilliard;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PublicOrderController extends Controller
{
    public function showOrderForm(string $code)
    {
        $table = TablesBilliard::where('code', $code)->firstOrFail();
        
        if ($table->status_id != 1) {
            return redirect()->back()->with('error', 'Bàn không sẵn sàng để đặt. Vui lòng liên hệ nhân viên.');
        }
        
        return view('order.create', compact('table'));
    }

    public function createOrder(Request $request, string $code)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
        ]);

        $table = TablesBilliard::where('code', $code)->firstOrFail();
        
        if ($table->status_id != 1) {
            return redirect()->back()->with('error', 'Bàn không sẵn sàng để đặt.');
        }

        $guestUser = User::create([
            'name' => $request->customer_name,
            'email' => User::generateGuestEmail(),
            'password' => Hash::make(\Illuminate\Support\Str::random(20)),
            'role' => 'guest',
        ]);

        $pendingStatus = OrderStatus::where('name', 'Chờ duyệt')->first();
        
        $order = Order::create([
            'user_id' => $guestUser->id,
            'table_id' => $table->id,
            'order_status_id' => $pendingStatus?->id ?? 1,
            'status' => 'pending',
            'notes' => 'Đơn hàng từ QR code',
        ]);

        $order->assignRole('guest');

        return redirect()->route('order.services', $order->id);
    }

    public function showServices($orderId)
    {
        $order = Order::with(['orderItems.service', 'table'])->findOrFail($orderId);
        $services = Service::where('active', true)->get();
        
        return view('order.services', compact('order', 'services'));
    }

    public function addService(Request $request, $orderId)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'qty' => 'required|integer|min:1',
        ]);

        $order = Order::findOrFail($orderId);
        $service = Service::findOrFail($request->service_id);

        $order->orderItems()->create([
            'service_id' => $service->id,
            'qty' => $request->qty,
            'unit_price' => $service->price,
            'total_price' => $service->price * $request->qty,
        ]);

        return redirect()->back()->with('success', 'Đã thêm dịch vụ vào đơn hàng.');
    }

    public function finishPlaying($orderId)
    {
        $order = Order::with('orderItems.service')->findOrFail($orderId);
        
        if ($order->status === 'pending' || $order->status === 'cancelled') {
            return redirect()->back()->with('error', 'Không thể kết thúc đơn hàng với trạng thái hiện tại.');
        }

        $order->finishPlaying();
        
        return redirect()->route('order.bill', $order->id);
    }

    public function showBill($orderId)
    {
        $order = Order::with(['orderItems.service', 'table', 'priceRate'])->findOrFail($orderId);
        
        return view('order.bill', compact('order'));
    }
}

