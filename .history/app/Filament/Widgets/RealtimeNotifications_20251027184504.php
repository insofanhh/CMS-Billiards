<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class RealtimeNotifications extends Widget
{
    protected static string $view = 'filament.widgets.realtime-notifications';
    
    protected static bool $isLazy = true;

    public function getViewData(): array
    {
        return [
            'pusherKey' => env('VITE_PUSHER_APP_KEY'),
            'pusherCluster' => env('VITE_PUSHER_APP_CLUSTER'),
        ];
    }
}

