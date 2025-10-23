<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Tự động tạo OrderItems khi chọn services
        if (isset($data['services']) && is_array($data['services'])) {
            $this->servicesData = $data['services'];
            unset($data['services']); // Xóa khỏi data để không lưu vào bảng orders
        }
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Tạo OrderItems sau khi tạo Order
        if (isset($this->servicesData) && is_array($this->servicesData)) {
            foreach ($this->servicesData as $serviceId) {
                $service = \App\Models\Service::find($serviceId);
                if ($service) {
                    $this->record->orderItems()->create([
                        'service_id' => $service->id,
                        'qty' => 1,
                        'unit_price' => $service->price,
                        'total_price' => $service->price,
                    ]);
                }
            }
        }
    }

    private $servicesData = [];
}
