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
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
let orderId = {{ $order->id }};
let timerInterval = null;
let startTime = null;

// Khởi tạo Pusher
const pusher = new Pusher('de55bb0e573c7bb44631', {
    cluster: 'ap1'
});

// Debug Pusher connection
pusher.connection.bind('connected', function() {
    console.log('Pusher connected successfully!');
});

pusher.connection.bind('error', function(err) {
    console.error('Pusher connection error:', err);
});

// Subscribe to order channel
const orderChannel = pusher.subscribe('order.' + orderId);

console.log('Subscribed to channel: order.' + orderId);

// Listen for order status changes
orderChannel.bind('order.status.changed', function(data) {
    console.log('Order status changed:', data);
    // Ưu tiên sử dụng order_status_name, fallback về status
    const status = data.order_status_name || data.status;
    updateOrderStatus(status, data.started_at);
});

// Listen for all events on this channel for debugging
orderChannel.bind_global(function(eventName, data) {
    console.log('Received event:', eventName, data);
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Setup add service form
    document.getElementById('add-service-form').addEventListener('submit', function(e) {
        e.preventDefault();
        addService();
    });
    
    // Load initial services
    loadOrderedServices();
});

function updateOrderStatus(status, startedAt = null) {
    console.log('Updating order status to:', status);
    
    const statusDiv = document.getElementById('order-status');
    const startButton = document.getElementById('start-button');
    const finishButton = document.getElementById('finish-button');
    const paymentButton = document.getElementById('payment-button');
    const playingTimer = document.getElementById('playing-timer');
    const servicesSection = document.getElementById('services-section');
    
    // Xử lý cả status cũ và mới
    if (status === 'active' || status === 'Đã xác nhận') {
        statusDiv.innerHTML = '✅ Đơn hàng đã được xác nhận! Bạn có thể bắt đầu chơi.';
        statusDiv.className = 'bg-green-100 text-green-800 p-3 rounded-md text-sm';
        startButton.classList.remove('hidden');
        finishButton.classList.add('hidden');
        paymentButton.classList.add('hidden');
        playingTimer.classList.add('hidden');
        servicesSection.classList.add('hidden');
        stopTimer();
    } else if (status === 'in_progress' || status === 'Đang chơi') {
        statusDiv.innerHTML = '🎱 Đang chơi... Bạn có thể đặt thêm dịch vụ hoặc kết thúc chơi.';
        statusDiv.className = 'bg-blue-100 text-blue-800 p-3 rounded-md text-sm';
        startButton.classList.add('hidden');
        finishButton.classList.remove('hidden');
        paymentButton.classList.add('hidden');
        playingTimer.classList.remove('hidden');
        servicesSection.classList.remove('hidden');
        
        if (startedAt) {
            startTime = new Date(startedAt);
            document.getElementById('start-time').textContent = startTime.toLocaleTimeString();
            startTimer();
        } else if (!startTime) {
            // Nếu chưa có startTime, set thời gian hiện tại
            startTime = new Date();
            document.getElementById('start-time').textContent = startTime.toLocaleTimeString();
            startTimer();
        }
    } else if (status === 'completed' || status === 'Hoàn thành') {
        statusDiv.innerHTML = '✅ Đã hoàn thành chơi.';
        statusDiv.className = 'bg-gray-100 text-gray-800 p-3 rounded-md text-sm';
        startButton.classList.add('hidden');
        finishButton.classList.add('hidden');
        paymentButton.classList.remove('hidden');
        playingTimer.classList.add('hidden');
        servicesSection.classList.add('hidden');
        stopTimer();
    } else {
        statusDiv.innerHTML = '⏳ Đang chờ xác nhận...';
        statusDiv.className = 'bg-yellow-100 text-yellow-800 p-3 rounded-md text-sm';
        
        // Cho phép customer tự bắt đầu chơi khi đang chờ xác nhận
        if (status === 'pending' || status === 'Chờ xác nhận') {
            startButton.classList.remove('hidden');
        } else {
            startButton.classList.add('hidden');
        }
        
        finishButton.classList.add('hidden');
        paymentButton.classList.add('hidden');
        playingTimer.classList.add('hidden');
        servicesSection.classList.add('hidden');
        stopTimer();
    }
}

function startTimer() {
    if (timerInterval) clearInterval(timerInterval);
    
    timerInterval = setInterval(function() {
        if (startTime) {
            const now = new Date();
            const diff = now - startTime;
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('timer-display').textContent = 
                `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
    }, 1000);
}

function stopTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

function startPlaying() {
    if (confirm('Bắt đầu tính giờ chơi?')) {
        axios.post(`/order/${orderId}/start`)
            .then(response => {
                if (response.data.success) {
                    // Bắt đầu timer ngay lập tức
                    startTime = new Date();
                    document.getElementById('start-time').textContent = startTime.toLocaleTimeString();
                    startTimer();
                    // Status sẽ được cập nhật qua Pusher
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
                    // Status sẽ được cập nhật qua Pusher
                }
            })
            .catch(error => {
                alert('Có lỗi xảy ra: ' + (error.response?.data?.error || 'Lỗi không xác định'));
            });
    }
}

function addService() {
    const serviceId = document.getElementById('service-select').value;
    const quantity = document.getElementById('service-quantity').value;
    
    if (!serviceId || !quantity) {
        alert('Vui lòng chọn dịch vụ và số lượng');
        return;
    }
    
    axios.post(`/order/${orderId}/add-service`, {
        service_id: serviceId,
        quantity: parseInt(quantity)
    })
    .then(response => {
        if (response.data.success) {
            alert(`Đã thêm ${response.data.service_name} x${response.data.quantity}`);
            document.getElementById('service-select').value = '';
            document.getElementById('service-quantity').value = '1';
            
            // Reload services từ server
            reloadOrderedServices();
        }
    })
    .catch(error => {
        alert('Có lỗi xảy ra: ' + (error.response?.data?.message || 'Lỗi không xác định'));
    });
}

function reloadOrderedServices() {
    // Gọi API để lấy danh sách services mới nhất
    axios.get(`/order/${orderId}/services`)
        .then(response => {
            const servicesList = document.getElementById('services-list');
            servicesList.innerHTML = '';
            
            if (response.data.services && response.data.services.length > 0) {
                response.data.services.forEach(item => {
                    const serviceItem = document.createElement('div');
                    serviceItem.className = 'flex justify-between bg-white p-2 rounded border';
                    serviceItem.innerHTML = `
                        <span>${item.service_name} x${item.qty}</span>
                        <span>${new Intl.NumberFormat('vi-VN').format(item.total_price)} VNĐ</span>
                    `;
                    servicesList.appendChild(serviceItem);
                });
            } else {
                servicesList.innerHTML = '<p class="text-gray-500 text-center">Chưa có dịch vụ nào</p>';
            }
        })
        .catch(error => {
            console.error('Lỗi load services:', error);
        });
}

function loadOrderedServices() {
    // Tạm thời hiển thị services từ order ban đầu
    const servicesList = document.getElementById('services-list');
    servicesList.innerHTML = '';
    
    @if($order->orderItems->count() > 0)
        @foreach($order->orderItems as $item)
            const serviceItem = document.createElement('div');
            serviceItem.className = 'flex justify-between bg-white p-2 rounded border';
            serviceItem.innerHTML = `
                <span>{{ $item->service->name ?? 'N/A' }} x{{ $item->qty }}</span>
                <span>{{ number_format($item->total_price) }} VNĐ</span>
            `;
            servicesList.appendChild(serviceItem);
        @endforeach
    @else
        servicesList.innerHTML = '<p class="text-gray-500 text-center">Chưa có dịch vụ nào</p>';
    @endif
}

function goToPayment() {
    window.location.href = `/order/${orderId}/bill`;
}
</script>
@endsection
