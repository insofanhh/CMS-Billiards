@extends('layouts.customer')

@section('title', 'Hóa đơn thanh toán')
@section('header', 'Hóa đơn thanh toán')

@section('content')
<div class="space-y-6">
    <!-- Thông tin bàn -->
    <div class="bg-blue-50 p-4 rounded-lg">
        <h3 class="font-semibold text-blue-800 mb-2">Thông tin bàn</h3>
        <div class="text-sm text-blue-700">
            <p><span class="font-medium">Bàn:</span> {{ $order->table->name }} ({{ $order->table->code }})</p>
            <p><span class="font-medium">Loại bàn:</span> {{ $order->table->typeTable->name }}</p>
            <p><span class="font-medium">Mã đơn hàng:</span> {{ $order->order_code ?? '#' . $order->id }}</p>
        </div>
    </div>

    <!-- Thời gian chơi -->
    <div class="bg-green-50 p-4 rounded-lg">
        <h3 class="font-semibold text-green-800 mb-2">Thời gian chơi</h3>
        <div class="text-sm text-green-700 space-y-1">
            <p><span class="font-medium">Bắt đầu:</span> {{ $order->started_at ? $order->started_at->format('d/m/Y H:i:s') : 'N/A' }}</p>
            <p><span class="font-medium">Kết thúc:</span> {{ $order->finished_at ? $order->finished_at->format('d/m/Y H:i:s') : 'N/A' }}</p>
            @if($order->started_at && $order->finished_at)
                @php
                    $duration = $order->started_at->diffInMinutes($order->finished_at);
                    $hours = floor($duration / 60);
                    $minutes = $duration % 60;
                @endphp
                <p><span class="font-medium">Tổng thời gian:</span> {{ $hours }}h {{ $minutes }}m</p>
                <p><span class="font-medium">Giá giờ:</span> {{ number_format($order->priceRate->price_per_hour) }} VNĐ/giờ</p>
            @endif
        </div>
    </div>

    <!-- Chi tiết hóa đơn -->
    <div class="bg-white border rounded-lg p-4">
        <h3 class="font-semibold text-gray-800 mb-4">Chi tiết hóa đơn</h3>
        
        <!-- Tiền giờ chơi -->
        <div class="space-y-2 mb-4">
            <div class="flex justify-between items-center py-2 border-b">
                <span class="font-medium">Tiền giờ chơi</span>
                <span>{{ number_format($playingCost) }} VNĐ</span>
            </div>
            
            <!-- Dịch vụ -->
            @if($order->orderItems->count() > 0)
                <div class="text-sm text-gray-600 mb-2">Dịch vụ:</div>
                @foreach($order->orderItems as $item)
                    <div class="flex justify-between items-center py-1 pl-4">
                        <span class="text-sm">{{ $item->service->name ?? 'N/A' }} x{{ $item->quantity }}</span>
                        <span class="text-sm">{{ number_format($item->total_price) }} VNĐ</span>
                    </div>
                @endforeach
                <div class="flex justify-between items-center py-2 border-b">
                    <span class="font-medium">Tổng dịch vụ</span>
                    <span>{{ number_format($servicesCost) }} VNĐ</span>
                </div>
            @endif
        </div>

        <!-- Tổng cộng -->
        <div class="border-t-2 pt-4">
            <div class="flex justify-between items-center text-lg font-bold">
                <span>Tổng cộng</span>
                <span class="text-red-600">{{ number_format($totalAmount) }} VNĐ</span>
            </div>
        </div>
    </div>

    <!-- Phương thức thanh toán -->
    <div class="bg-yellow-50 p-4 rounded-lg">
        <h3 class="font-semibold text-yellow-800 mb-2">Phương thức thanh toán</h3>
        <div class="space-y-2">
            <label class="flex items-center">
                <input type="radio" name="payment_method" value="cash" checked class="mr-2">
                <span class="text-sm">Tiền mặt</span>
            </label>
            <label class="flex items-center">
                <input type="radio" name="payment_method" value="transfer" class="mr-2">
                <span class="text-sm">Chuyển khoản</span>
            </label>
        </div>
    </div>

    <!-- Thông tin chuyển khoản -->
    <div id="transfer-info" class="hidden bg-blue-50 p-4 rounded-lg">
        <h3 class="font-semibold text-blue-800 mb-2">Thông tin chuyển khoản</h3>
        <div class="text-sm text-blue-700 space-y-1">
            <p><span class="font-medium">Ngân hàng:</span> Vietcombank</p>
            <p><span class="font-medium">Số tài khoản:</span> 1234567890</p>
            <p><span class="font-medium">Chủ tài khoản:</span> BILLIARDS CENTER</p>
            <p><span class="font-medium">Nội dung:</span> Thanh toan don {{ $order->order_code ?? $order->id }}</p>
        </div>
    </div>

    <!-- Nút thanh toán -->
    <div class="space-y-3">
        <button onclick="confirmPayment()" 
                class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 font-semibold">
            Xác nhận thanh toán {{ number_format($totalAmount) }} VNĐ
        </button>
        
        <button onclick="goBack()" 
                class="w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-400">
            Quay lại
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Handle payment method change
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const transferInfo = document.getElementById('transfer-info');
        if (this.value === 'transfer') {
            transferInfo.classList.remove('hidden');
        } else {
            transferInfo.classList.add('hidden');
        }
    });
});

function confirmPayment() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    const message = paymentMethod === 'cash' 
        ? 'Xác nhận thanh toán bằng tiền mặt?' 
        : 'Xác nhận đã chuyển khoản?';
    
    if (confirm(message)) {
        alert('Cảm ơn bạn đã sử dụng dịch vụ! Hẹn gặp lại.');
        // Redirect to home or success page
        window.location.href = '/';
    }
}

function goBack() {
    window.history.back();
}
</script>
@endsection
