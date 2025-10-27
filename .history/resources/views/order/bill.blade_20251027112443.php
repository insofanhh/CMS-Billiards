@extends('layouts.public')

@section('title', 'Hóa đơn')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-2xl font-bold text-gray-900 text-center">Hóa đơn thanh toán</h2>
            <p class="text-sm text-gray-600 text-center mt-1">Mã đơn: {{ $order->order_code ?? $order->id }}</p>
        </div>

        <div class="px-6 py-4">
            <div class="mb-4 grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Bàn:</p>
                    <p class="font-medium">{{ $order->table->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Khách hàng:</p>
                    <p class="font-medium">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Bắt đầu:</p>
                    <p class="font-medium">{{ $order->start_at ? $order->start_at->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Kết thúc:</p>
                    <p class="font-medium">{{ $order->end_at ? $order->end_at->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>
            </div>

            <div class="mb-4">
                @if($order->orderItems->count() > 0)
                    <h3 class="text-lg font-semibold mb-2">Dịch vụ đã sử dụng:</h3>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Dịch vụ</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">SL</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Đơn giá</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="px-4 py-2 text-sm">{{ $item->service->name }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $item->qty }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                                    <td class="px-4 py-2 text-sm font-medium">{{ number_format($item->total_price, 0, ',', '.') }}đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="mb-4 border-t border-gray-200 pt-4">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Tổng tiền dịch vụ:</span>
                    <span class="font-medium">
                        {{ number_format($order->orderItems->sum('total_price'), 0, ',', '.') }}đ
                    </span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Giờ chơi:</span>
                    <span class="font-medium">{{ $order->total_play_time_minutes ?? 0 }} phút</span>
                </div>
                @if(isset($order->total_before_discount))
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600">Tiền giờ chơi:</span>
                        <span class="font-medium">{{ number_format($order->total_before_discount - $order->orderItems->sum('total_price'), 0, ',', '.') }}đ</span>
                    </div>
                @endif
                <div class="flex justify-between text-lg font-bold border-t border-gray-200 pt-2 mt-2">
                    <span>Tổng cộng:</span>
                    <span>{{ number_format($order->total_paid ?? 0, 0, ',', '.') }}đ</span>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <p class="text-sm text-yellow-800 text-center">
                    <strong>Vui lòng thanh toán tại quầy thu ngân</strong>
                </p>
            </div>

            <div class="text-center">
                <a href="/" class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Trang chủ
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

