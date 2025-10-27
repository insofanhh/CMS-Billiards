@php
    use Illuminate\Support\Facades\Storage;
    $record = $getRecord();
    $qrCodePath = $record?->qr_code;
    $qrUrl = $qrCodePath ? asset('storage/' . $qrCodePath) : '';
@endphp

<div class="space-y-2">
    @if($qrCodePath)
        <div class="flex items-center gap-4">
            <img src="{{ $qrUrl }}" alt="QR Code" class="w-32 h-32 border rounded" onerror="this.style.display='none';this.nextElementSibling.querySelector('.error-message').style.display='block';">
            <div>
                <p class="text-sm text-gray-600">Link: {{ config('app.url') }}/order/table/{{ $record?->code }}</p>
                <a href="{{ $qrUrl }}" target="_blank" class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                    Xem QR Code
                </a>
                <p class="error-message text-sm text-red-600" style="display:none;">Không thể tải ảnh: {{ $qrUrl }}</p>
            </div>
        </div>
        <div class="p-2 bg-gray-100 text-xs text-gray-600">
            Path: {{ $qrCodePath }}<br>
            URL: {{ $qrUrl }}
        </div>
    @else
        <div class="p-4 bg-gray-100 rounded">
            <p class="text-sm text-red-600 italic">QR Code chưa được tạo. Vui lòng lưu lại bàn để tạo QR Code tự động.</p>
        </div>
    @endif
</div>

