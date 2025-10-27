@extends('layouts.customer')

@section('title', 'Đặt bàn thành công')
@section('header', 'Đặt bàn thành công')

@section('content')
<div class="text-center space-y-6">
    <!-- Icon thành công -->
    <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
    </div>
    
    <div>
        <h2 class="text-xl font-semibold text-green-600 mb-2">Đặt bàn thành công!</h2>
        <p class="text-gray-600">Đơn hàng của bạn đã được tạo và đang chờ xác nhận từ quản lý.</p>
    </div>

    <!-- Thông tin đơn hàng -->
    <div class="bg-gray-50 p-4 rounded-lg text-left space-y-2">
        <h3 class="font-semibold mb-3">Thông tin đơn hàng</h3>
        <div class="space-y-1 text-sm">
            <p><span class="font-medium">Mã đơn hàng:</span> {{ $order->order_code ?? '#' . $order->id }}</p>
            <p><span class="font-medium">Bàn:</span> {{ $table->name }} ({{ $table->code }})</p>
            <p><span class="font-medium">Giá giờ:</span> {{ $order->priceRate ? number_format($order->priceRate->price_per_hour) . ' VNĐ/giờ' : 'N/A' }}</p>
            <p><span class="font-medium">Trạng thái:</span> 
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                    Chờ xác nhận
                </span>
            </p>
            <p><span class="font-medium">Thời gian tạo:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        
        @if($order->orderItems->count() > 0)
            <div class="mt-3">
                <p class="font-medium text-sm mb-2">Dịch vụ đã chọn:</p>
                <ul class="text-sm space-y-1">
                    @foreach($order->orderItems as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->service->name ?? 'N/A' }} x{{ $item->qty }}</span>
                            <span>{{ number_format($item->total_price) }} VNĐ</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Hướng dẫn -->
    <div class="bg-blue-50 p-4 rounded-lg text-left">
        <h3 class="font-semibold text-blue-800 mb-2">Hướng dẫn tiếp theo:</h3>
        <ol class="text-sm text-blue-700 space-y-1 list-decimal list-inside">
            <li>Chờ quản lý xác nhận đơn hàng</li>
            <li>Sau khi được xác nhận, bạn có thể bắt đầu chơi</li>
            <li>Khi kết thúc, thông báo cho nhân viên để thanh toán</li>
        </ol>
    </div>

    <!-- Trạng thái realtime -->
    <div id="order-status" class="bg-yellow-100 text-yellow-800 p-3 rounded-md text-sm">
        ⏳ Đang chờ xác nhận...
    </div>
    
    <!-- Timer khi đang chơi -->
    <div id="playing-timer" class="hidden bg-blue-50 p-4 rounded-lg">
        <h3 class="font-semibold text-blue-800 mb-2">Thời gian chơi</h3>
        <div class="text-2xl font-mono text-blue-600" id="timer-display">00:00:00</div>
        <p class="text-sm text-blue-600 mt-1">Bắt đầu: <span id="start-time"></span></p>
    </div>

    <!-- Form order thêm dịch vụ -->
    <div id="services-section" class="hidden bg-green-50 p-4 rounded-lg">
        <h3 class="font-semibold text-green-800 mb-3">Đặt thêm dịch vụ</h3>
        <form id="add-service-form" class="space-y-3">
            <div>
                <select id="service-select" class="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500">
                    <option value="">Chọn dịch vụ...</option>
                    @foreach(\App\Models\Service::where('active', true)->get() as $service)
                        <option value="{{ $service->id }}" data-price="{{ $service->price }}">
                            {{ $service->name }} - {{ number_format($service->price) }} VNĐ
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="number" id="service-quantity" min="1" value="1" 
                       class="w-full p-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500"
                       placeholder="Số lượng">
            </div>
            <button type="submit" 
                    class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                Thêm dịch vụ
            </button>
        </form>
        
        <!-- Danh sách dịch vụ đã order -->
        <div id="ordered-services" class="mt-4">
            <h4 class="font-medium text-green-800 mb-2">Dịch vụ đã đặt:</h4>
            <div id="services-list" class="space-y-1 text-sm">
                <!-- Services sẽ được cập nhật realtime -->
            </div>
        </div>
    </div>

    <!-- Action buttons -->
    <div class="space-y-3">
        <div id="start-button" class="hidden">
            <button onclick="startPlaying()" 
                    class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                Bắt đầu chơi
            </button>
        </div>
        
        <div id="finish-button" class="hidden">
            <button onclick="finishPlaying()" 
                    class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                Kết thúc chơi
            </button>
        </div>
        
        <div id="payment-button" class="hidden">
            <button onclick="goToPayment()" 
                    class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                Thanh toán
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
let orderId = {{ $order->id }};

function checkOrderStatus() {
    // Giả lập kiểm tra trạng thái - trong thực tế sẽ gọi API
    fetch(`/api/order/${orderId}/status`)
        .then(response => response.json())
        .then(data => {
            updateOrderStatus(data.status);
        })
        .catch(error => {
            console.log('Chưa có API kiểm tra trạng thái');
            // Giả lập trạng thái đã xác nhận để demo
            setTimeout(() => {
                updateOrderStatus('active');
            }, 1000);
        });
}

function updateOrderStatus(status) {
    const statusDiv = document.getElementById('order-status');
    const startButton = document.getElementById('start-button');
    const finishButton = document.getElementById('finish-button');
    
    statusDiv.classList.remove('hidden');
    
    if (status === 'active') {
        statusDiv.innerHTML = '<div class="p-3 bg-green-100 text-green-800 rounded-md text-sm">✅ Đơn hàng đã được xác nhận! Bạn có thể bắt đầu chơi.</div>';
        startButton.classList.remove('hidden');
    } else if (status === 'in_progress') {
        statusDiv.innerHTML = '<div class="p-3 bg-blue-100 text-blue-800 rounded-md text-sm">🎱 Đang chơi... Nhấn "Kết thúc chơi" khi hoàn tất.</div>';
        startButton.classList.add('hidden');
        finishButton.classList.remove('hidden');
    } else if (status === 'completed') {
        statusDiv.innerHTML = '<div class="p-3 bg-gray-100 text-gray-800 rounded-md text-sm">✅ Đã hoàn thành. Vui lòng thanh toán tại quầy.</div>';
        startButton.classList.add('hidden');
        finishButton.classList.add('hidden');
    } else {
        statusDiv.innerHTML = '<div class="p-3 bg-yellow-100 text-yellow-800 rounded-md text-sm">⏳ Đang chờ xác nhận...</div>';
    }
}

function startPlaying() {
    if (confirm('Bắt đầu tính giờ chơi?')) {
        axios.post(`/order/${orderId}/start`)
            .then(response => {
                if (response.data.success) {
                    alert('Đã bắt đầu tính giờ chơi!');
                    updateOrderStatus('in_progress');
                }
            })
            .catch(error => {
                alert('Có lỗi xảy ra: ' + (error.response?.data?.error || 'Lỗi không xác định'));
            });
    }
}

function finishPlaying() {
    if (confirm('Kết thúc chơi và tính tiền?')) {
        axios.post(`/order/${orderId}/finish`)
            .then(response => {
                if (response.data.success) {
                    alert(`Đã kết thúc chơi! Tổng tiền: ${response.data.total_amount.toLocaleString()} VNĐ`);
                    updateOrderStatus('completed');
                }
            })
            .catch(error => {
                alert('Có lỗi xảy ra: ' + (error.response?.data?.error || 'Lỗi không xác định'));
            });
    }
}
</script>
@endsection
