@php
    use Illuminate\Support\Facades\Storage;
    $record = $getRecord();
    $qrCodePath = $record?->qr_code;
    $qrCodeExists = $qrCodePath && Storage::disk('public')->exists($qrCodePath);
    $qrUrl = $qrCodePath ? Storage::disk('public')->url($qrCodePath) : '';
@endphp

<div class="space-y-2">
    @if($qrCodeExists)
        <div class="flex items-center gap-4">
            <img src="{{ $qrUrl }}" alt="QR Code" class="w-32 h-32 border rounded">
            <div>
                <p class="text-sm text-gray-600">Link: {{ config('app.url') }}/order/table/{{ $record?->code }}</p>
                <a href="{{ $qrUrl }}" target="_blank" class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                    Xem QR Code
                </a>
            </div>
        </div>
    @else
        <div class="p-4 bg-gray-100 rounded">
            <p class="text-sm text-gray-700 mb-2">Path: {{ $qrCodePath ?? 'NULL' }}</p>
            <p class="text-sm text-gray-700 mb-2">Exists: {{ Storage::disk('public')->exists($qrCodePath) ? 'YES' : 'NO' }}</p>
            <p class="text-sm text-gray-700 mb-2">URL: {{ $qrUrl }}</p>
            <p class="text-sm text-red-600 italic">QR Code chưa được tạo. Vui lòng lưu lại bàn để tạo QR Code tự động.</p>
        </div>
    @endif
</div>

