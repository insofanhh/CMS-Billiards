<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div class="space-y-4">
        @if($getRecord() && $getRecord()->qr_code)
            <!-- Hiển thị QR Code -->
            <div class="bg-white p-4 rounded-lg border text-center">
                <div class="mb-3">
                    <h4 class="font-semibold text-gray-700">Mã QR cho bàn {{ $getRecord()->name }}</h4>
                    <p class="text-sm text-gray-500">Khách hàng quét mã này để đặt bàn</p>
                </div>
                
                <!-- QR Code SVG -->
                <div class="flex justify-center mb-3">
                    <div class="bg-white p-2 rounded border">
                        {!! $getRecord()->qr_code !!}
                    </div>
                </div>
                
                <!-- Link đặt bàn -->
                <div class="space-y-2">
                    <p class="text-sm font-medium text-gray-700">Link đặt bàn:</p>
                    <div class="bg-gray-50 p-2 rounded text-xs font-mono break-all">
                        {{ $getRecord()->getOrderUrl() }}
                    </div>
                    
                    <!-- Nút copy link -->
                    <button type="button" 
                            onclick="copyToClipboard('{{ $getRecord()->getOrderUrl() }}')"
                            class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        Copy Link
                    </button>
                    
                    <!-- Nút tạo lại QR -->
                    <button type="button" 
                            onclick="regenerateQR({{ $getRecord()->id }})"
                            class="inline-flex items-center px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 ml-2">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Tạo lại QR
                    </button>
                </div>
            </div>
            
            <!-- Hướng dẫn sử dụng -->
            <div class="bg-blue-50 p-3 rounded-lg">
                <h5 class="font-medium text-blue-800 mb-2">Hướng dẫn sử dụng:</h5>
                <ul class="text-sm text-blue-700 space-y-1 list-disc list-inside">
                    <li>In mã QR này và dán lên bàn để khách hàng quét</li>
                    <li>Khách hàng quét mã → điền thông tin → tạo đơn hàng</li>
                    <li>Admin nhận thông báo và xác nhận đơn hàng</li>
                    <li>Khách hàng bắt đầu chơi và thanh toán khi kết thúc</li>
                </ul>
            </div>
        @else
            <div class="bg-yellow-50 p-3 rounded-lg text-center">
                <p class="text-yellow-700 text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Mã QR sẽ được tạo tự động sau khi lưu bàn
                </p>
            </div>
        @endif
    </div>
</x-dynamic-component>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Hiển thị thông báo thành công
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50';
        notification.textContent = 'Đã copy link!';
        document.body.appendChild(notification);
        
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 2000);
    }).catch(function(err) {
        alert('Không thể copy: ' + err);
    });
}

function regenerateQR(tableId) {
    if (confirm('Tạo lại mã QR cho bàn này?')) {
        // Gọi API để tạo lại QR code
        fetch(`/admin/tables-billiards/${tableId}/regenerate-qr`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload(); // Reload trang để hiển thị QR mới
            } else {
                alert('Có lỗi xảy ra: ' + data.message);
            }
        })
        .catch(error => {
            alert('Có lỗi xảy ra: ' + error.message);
        });
    }
}
</script>

