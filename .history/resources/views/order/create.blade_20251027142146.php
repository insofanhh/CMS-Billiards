@extends('layouts.customer')

@section('title', 'Đặt bàn - ' . $table->name)
@section('header', 'Đặt bàn ' . $table->name)

@section('content')
<div class="space-y-6">
    <!-- Thông tin bàn -->
    <div class="bg-blue-50 p-4 rounded-lg">
        <h2 class="font-semibold text-lg mb-2">Thông tin bàn</h2>
        <div class="space-y-1 text-sm">
            <p><span class="font-medium">Mã bàn:</span> {{ $table->code }}</p>
            <p><span class="font-medium">Tên bàn:</span> {{ $table->name }}</p>
            <p><span class="font-medium">Loại bàn:</span> {{ $table->typeTable->name ?? 'N/A' }}</p>
            <p><span class="font-medium">Số ghế:</span> {{ $table->seats }}</p>
            @if($table->location)
                <p><span class="font-medium">Vị trí:</span> {{ $table->location }}</p>
            @endif
        </div>
    </div>

    <!-- Form đặt bàn -->
    <form action="{{ route('order.create', $table->code) }}" method="POST" class="space-y-4">
        @csrf
        
        <!-- Thông tin khách hàng -->
        <div class="space-y-4">
            <h3 class="font-semibold">Thông tin khách hàng</h3>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Họ tên <span class="text-red-500">*</span>
                </label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Số điện thoại <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>
        </div>

        <!-- Chọn giá giờ -->
        <div>
            <h3 class="font-semibold mb-2">Chọn giá giờ <span class="text-red-500">*</span></h3>
            <div class="space-y-2">
                @foreach($priceRates as $rate)
                    <label class="flex items-center p-3 border border-gray-300 rounded-md hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="price_rate_id" value="{{ $rate->id }}" 
                               class="mr-3" {{ old('price_rate_id') == $rate->id ? 'checked' : '' }} required>
                        <div class="flex-1">
                            <div class="font-medium">{{ $rate->tableType->name ?? 'Giá cơ bản' }}</div>
                            <div class="text-sm text-gray-600">{{ number_format($rate->price_per_hour) }} VNĐ/giờ</div>
                            @if($rate->tableType && $rate->tableType->description)
                                <div class="text-xs text-gray-500">{{ $rate->tableType->description }}</div>
                            @endif
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Chọn dịch vụ -->
        @if($services->count() > 0)
            <div>
                <h3 class="font-semibold mb-2">Dịch vụ thêm (tùy chọn)</h3>
                <div class="space-y-3">
                    @foreach($services as $service)
                        <div class="border border-gray-300 rounded-md p-3">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <div class="font-medium">{{ $service->name }}</div>
                                    <div class="text-sm text-gray-600">{{ number_format($service->price) }} VNĐ</div>
                                    @if($service->description)
                                        <div class="text-xs text-gray-500">{{ $service->description }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <label class="text-sm">Số lượng:</label>
                                <input type="number" name="services[{{ $service->id }}][quantity]" 
                                       value="{{ old('services.' . $service->id . '.quantity', 0) }}"
                                       min="0" max="10" 
                                       class="w-20 px-2 py-1 border border-gray-300 rounded text-center">
                                <input type="hidden" name="services[{{ $service->id }}][id]" value="{{ $service->id }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Nút submit -->
        <button type="submit" 
                class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
            Đặt bàn ngay
        </button>
    </form>
</div>
@endsection
