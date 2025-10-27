<?php

namespace App\Filament\Resources\Orders\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderNotificationsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $pendingOrders = Order::where('status', 'pending')->count();
        $activeOrders = Order::where('status', 'active')->count();
        $playingOrders = Order::where('status', 'in_progress')->count();
        $todayOrders = Order::whereDate('created_at', today())->count();

        return [
            Stat::make('Đơn hàng chờ xác nhận', $pendingOrders)
                ->description('Cần xử lý ngay')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingOrders > 0 ? 'warning' : 'success')
                ->extraAttributes([
                    'class' => $pendingOrders > 0 ? 'animate-pulse' : '',
                ]),
                
            Stat::make('Đơn hàng đã xác nhận', $activeOrders)
                ->description('Chờ khách bắt đầu chơi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),
                
            Stat::make('Đang chơi', $playingOrders)
                ->description('Bàn đang hoạt động')
                ->descriptionIcon('heroicon-m-play')
                ->color('success'),
                
            Stat::make('Đơn hàng hôm nay', $todayOrders)
                ->description('Tổng đơn hàng trong ngày')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
        ];
    }

    public function getPollingInterval(): ?string
    {
        return '5s'; // Refresh every 5 seconds
    }
}
