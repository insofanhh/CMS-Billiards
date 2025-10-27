<div class="space-y-6">
    <!-- QR Code Display -->
    <div class="text-center">
        <div class="bg-white p-6 rounded-lg border inline-block">
            {!! $table->qr_code !!}
        </div>
    </div>
    
    <!-- Table Info -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-800 mb-3">Thông tin bàn</h4>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span class="font-medium text-gray-600">Mã bàn:</span>
                <span class="text-gray-800">{{ $table->code }}</span>
            </div>
            <div>
                <span class="font-medium text-gray-600">Tên bàn:</span>
                <span class="text-gray-800">{{ $table->name }}</span>
            </div>
            <div>
                <span class="font-medium text-gray-600">Loại bàn:</span>
                <span class="text-gray-800">{{ $table->typeTable->name ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="font-medium text-gray-600">Số ghế:</span>
                <span class="text-gray-800">{{ $table->seats }}</span>
            </div>
        </div>
    </div>
    
    <!-- Order URL -->
    <div class="space-y-3">
        <h4 class="font-semibold text-gray-800">Link đặt bàn</h4>
        <div class="bg-gray-100 p-3 rounded font-mono text-sm break-all">
            {{ $table->getOrderUrl() }}
        </div>
        
        <!-- Action Buttons -->
        <div class="flex space-x-2">
            <button onclick="copyToClipboard('{{ $table->getOrderUrl() }}')"
                    class="flex-1 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                📋 Copy Link
            </button>
            
            <button onclick="printQR()"
                    class="flex-1 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
                🖨️ In QR Code
            </button>
        </div>
    </div>
    
    <!-- Instructions -->
    <div class="bg-blue-50 p-4 rounded-lg">
        <h4 class="font-semibold text-blue-800 mb-2">Hướng dẫn sử dụng</h4>
        <ol class="text-sm text-blue-700 space-y-1 list-decimal list-inside">
            <li>In mã QR này và dán lên bàn</li>
            <li>Khách hàng quét mã QR để truy cập trang đặt bàn</li>
            <li>Khách hàng điền thông tin và tạo đơn hàng</li>
            <li>Admin nhận thông báo và xác nhận đơn hàng</li>
            <li>Khách hàng bắt đầu chơi và thanh toán khi kết thúc</li>
        </ol>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Tạo thông báo thành công
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50';
        notification.textContent = '✅ Đã copy link!';
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 3000);
    }).catch(function(err) {
        alert('Không thể copy: ' + err);
    });
}

function printQR() {
    // Tạo cửa sổ in với chỉ QR code và thông tin bàn
    const printWindow = window.open('', '_blank');
    const qrCode = `{!! addslashes($table->qr_code) !!}`;
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>QR Code - {{ $table->name }}</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    text-align: center; 
                    padding: 20px;
                    margin: 0;
                }
                .qr-container { 
                    border: 2px solid #000; 
                    padding: 20px; 
                    margin: 20px auto;
                    display: inline-block;
                    background: white;
                }
                .table-info {
                    margin-top: 20px;
                    font-size: 18px;
                    font-weight: bold;
                }
                .instructions {
                    margin-top: 20px;
                    font-size: 14px;
                    text-align: left;
                    max-width: 400px;
                    margin-left: auto;
                    margin-right: auto;
                }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="qr-container">
                ${qrCode}
            </div>
            <div class="table-info">
                {{ $table->name }} ({{ $table->code }})
            </div>
            <div class="instructions">
                <h3>Hướng dẫn:</h3>
                <ol>
                    <li>Quét mã QR để đặt bàn</li>
                    <li>Điền thông tin khách hàng</li>
                    <li>Chờ xác nhận từ quản lý</li>
                    <li>Bắt đầu chơi và thanh toán</li>
                </ol>
            </div>
            <div class="no-print" style="margin-top: 30px;">
                <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">In ngay</button>
                <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; margin-left: 10px;">Đóng</button>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    
    // Tự động in sau khi load xong
    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.print();
        }, 500);
    };
}
</script>

