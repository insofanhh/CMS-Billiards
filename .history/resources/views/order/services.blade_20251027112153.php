@extends('layouts.public')

@section('title', 'Menu dịch vụ')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-lg mb-4">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Menu dịch vụ</h2>
            <p class="text-sm text-gray-600 mt-1">Bàn: {{ $order->table->name }} - Đơn: #{{ $order->order_code ?? $order->id }}</p>
        </div>

        <div class="px-6 py-4">
            <div class="mb-4">
                <span class="px-3 py-1 bg-{{ $order->status === 'in_progress' ? 'green' : 'yellow' }}-100 text-{{ $order->status === 'in_progress' ? 'green' : 'yellow' }}-800 rounded-full text-sm font-medium">
                    @if($order->status === 'pending')
                        Chờ duyệt
                    @elseif($order->status === 'in_progress')
                        Đang chơi
                    @else
                        {{ $order->status }}
                    @endif
                </span>
            </div>

            <h3 class="text-lg font-medium mb-3">Đơn hàng hiện tại:</h3>
            
            @if($order->orderItems->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dịch vụ</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đơn giá</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->service->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->qty }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ number_format($item->total_price, 0, ',', '.') }}đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 italic">Chưa có dịch vụ nào trong đơn hàng</p>
            @endif
        </div>
    </div>

    <div class="bg-white shadow rounded-lg mb-4">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Chọn dịch vụ</h3>
        </div>

        <div class="px-6 py-4">
            <form method="POST" action="{{ route('order.add-service', $order->id) }}">
                @csrf
                
                <div class="mb-4">
                    <label for="service_id" class="block text-sm font-medium text-gray-700 mb-2">Dịch vụ</label>
                    <select name="service_id" id="service_id" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('service_id') border-red-500 @enderror"
                            required>
                        <option value="">Chọn dịch vụ...</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} - {{ number_format($service->price, 0, ',', '.') }}đ</option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="qty" class="block text-sm font-medium text-gray-700 mb-2">Số lượng</label>
                    <input type="number" 
                           name="qty" 
                           id="qty"
                           min="1"
                           value="1"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('qty') border-red-500 @enderror"
                           required>
                    @error('qty')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" 
                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Thêm vào đơn
                </button>
            </form>
        </div>
    </div>

    @if($order->status === 'in_progress')
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4">
                <form method="POST" action="{{ route('order.finish', $order->id) }}" 
                      onsubmit="return confirm('Bạn có chắc muốn kết thúc chơi?');">
                    @csrf
                    <button type="submit" 
                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-3 px-6 rounded focus:outline-none focus:shadow-outline w-full text-lg">
                        Kết thúc chơi
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

