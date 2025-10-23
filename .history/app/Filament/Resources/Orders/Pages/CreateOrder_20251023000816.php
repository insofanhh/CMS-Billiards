<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Lưu order_items data để xử lý sau
        if (isset($data['order_items']) && is_array($data['order_items'])) {
            $this->orderItemsData = $data['order_items'];
            unset($data['order_items']); // Xóa khỏi data để không lưu vào bảng orders
        }
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Tạo OrderItems sau khi tạo Order
        if (!empty($this->orderItemsData) && is_array($this->orderItemsData)) {
            foreach ($this->orderItemsData as $itemData) {
                if (isset($itemData['service_id']) && isset($itemData['qty'])) {
                    try {
                        \App\Models\OrderItem::create([
                            'order_id' => $this->record->id,
                            'service_id' => $itemData['service_id'],
                            'qty' => $itemData['qty'],
                            'unit_price' => $itemData['unit_price'] ?? 0,
                            'total_price' => $itemData['total_price'] ?? 0,
                        ]);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Error creating OrderItem: ' . $e->getMessage());
                    }
                }
            }
        }
    }

    private $orderItemsData = [];
}
