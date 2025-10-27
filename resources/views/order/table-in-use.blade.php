@extends('layouts.customer')

@section('title', 'Bàn đang được sử dụng')
@section('header', 'Bàn ' . $table->name)

@section('content')
<div class="text-center space-y-6">
    <!-- Icon cảnh báo -->
    <div class="mx-auto w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
        </svg>
    </div>
    
    <div>
        <h2 class="text-xl font-semibold text-yellow-600 mb-2">Bàn đang được sử dụng</h2>
        <p class="text-gray-600">Bàn này hiện tại đang có khách chơi. Vui lòng chọn bàn khác hoặc quay lại sau.</p>
    </div>

    <!-- Thông tin bàn -->
    <div class="bg-gray-50 p-4 rounded-lg text-left space-y-2">
        <h3 class="font-semibold mb-3">Thông tin bàn</h3>
        <div class="space-y-1 text-sm">
            <p><span class="font-medium">Mã bàn:</span> {{ $table->code }}</p>
            <p><span class="font-medium">Tên bàn:</span> {{ $table->name }}</p>
            <p><span class="font-medium">Loại bàn:</span> {{ $table->typeTable->name ?? 'N/A' }}</p>
            <p><span class="font-medium">Trạng thái:</span> 
                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">
                    Đang sử dụng
                </span>
            </p>
        </div>
    </div>

    @if($activeOrder)
        <!-- Thông tin đơn hàng hiện tại -->
        <div class="bg-blue-50 p-4 rounded-lg text-left">
            <h3 class="font-semibold text-blue-800 mb-3">Đơn hàng hiện tại</h3>
            <div class="space-y-1 text-sm text-blue-700">
                <p><span class="font-medium">Mã đơn:</span> {{ $activeOrder->order_code ?? '#' . $activeOrder->id }}</p>
                <p><span class="font-medium">Trạng thái:</span> 
                    @if($activeOrder->status === 'pending')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Chờ xác nhận</span>
                    @elseif($activeOrder->status === 'active')
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Đã xác nhận</span>
                    @elseif($activeOrder->status === 'in_progress')
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">Đang chơi</span>
                    @endif
                </p>
                @if($activeOrder->start_at)
                    <p><span class="font-medium">Bắt đầu:</span> {{ $activeOrder->start_at->format('H:i d/m/Y') }}</p>
                    @if($activeOrder->status === 'in_progress')
                        <p><span class="font-medium">Thời gian chơi:</span> 
                            <span id="play-time">{{ $activeOrder->start_at->diffForHumans() }}</span>
                        </p>
                    @endif
                @endif
            </div>
        </div>
    @endif

    <!-- Hướng dẫn -->
    <div class="bg-gray-50 p-4 rounded-lg text-left">
        <h3 class="font-semibold mb-2">Gợi ý:</h3>
        <ul class="text-sm text-gray-600 space-y-1 list-disc list-inside">
            <li>Kiểm tra các bàn khác có sẵn</li>
            <li>Liên hệ nhân viên để biết thời gian dự kiến bàn này trống</li>
            <li>Quay lại sau ít phút để kiểm tra lại</li>
        </ul>
    </div>

    <!-- Nút làm mới -->
    <button onclick="window.location.reload()" 
            class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        Làm mới trang
    </button>
</div>
@endsection

@section('scripts')
@if($activeOrder && $activeOrder->status === 'in_progress' && $activeOrder->start_at)
<script>
// Cập nhật thời gian chơi theo thời gian thực
function updatePlayTime() {
    const startTime = new Date('{{ $activeOrder->start_at->toISOString() }}');
    const now = new Date();
    const diffMs = now - startTime;
    
    const hours = Math.floor(diffMs / (1000 * 60 * 60));
    const minutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
    
    const playTimeElement = document.getElementById('play-time');
    if (playTimeElement) {
        playTimeElement.textContent = `${hours} giờ ${minutes} phút`;
    }
}

// Cập nhật mỗi phút
setInterval(updatePlayTime, 60000);
updatePlayTime(); // Cập nhật ngay lập tức
</script>
@endif
@endsection

