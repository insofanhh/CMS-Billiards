@extends('layouts.public')

@section('title', 'Đặt bàn')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Đặt bàn {{ $table->code }}</h2>
        </div>

        <div class="px-6 py-4">
            <div class="mb-4">
                <p class="text-sm text-gray-600"><strong>Tên bàn:</strong> {{ $table->name }}</p>
                <p class="text-sm text-gray-600"><strong>Vị trí:</strong> {{ $table->location ?? 'N/A' }}</p>
                <p class="text-sm text-gray-600"><strong>Trạng thái:</strong> 
                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded">{{ $table->status->name ?? 'Trống' }}</span>
                </p>
            </div>

            <form method="POST" action="{{ route('order.create', $table->code) }}">
                @csrf

                <div class="mb-4">
                    <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Tên của bạn <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="customer_name" 
                           id="customer_name"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('customer_name') border-red-500 @enderror"
                           value="{{ old('customer_name') }}"
                           required>
                    @error('customer_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                        Bắt đầu chơi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

