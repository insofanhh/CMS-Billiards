@php
    use Illuminate\Support\Facades\Storage;
    $qrCodePath = $getRecord()?->qr_code;
@endphp

<div class="space-y-2">
    @if($qrCodePath && Storage::exists($qrCodePath))
        <div class="flex items-center gap-4">
            <img src="{{ Storage::url($qrCodePath) }}" alt="QR Code" class="w-32 h-32 border rounded">
            <div>
                <p class="text-sm text-gray-600">Link: {{ config('app.url') }}/order/table/{{ $getRecord()?->code }}</p>
                <a href="{{ Storage::url($qrCodePath) }}" download class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                    Tải xuống QR Code
                </a>
            </div>
        </div>
    @else
        <p class="text-sm text-gray-500 italic">Mã QR sẽ được tạo tự động khi lưu bàn</p>
    @endif
</div>

