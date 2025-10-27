<?php

namespace App\Filament\Resources\Orders\Widgets;

use Filament\Notifications\Notification;
use Livewire\Component;

class OrderNotificationWidget extends Component
{
    protected static string $view = 'filament.widgets.order-notification-widget';

    public function mount(): void
    {
        $this->listenForNotifications();
    }

    protected function listenForNotifications(): void
    {
        $this->js('
            window.Echo.private("admin-notifications")
                .notification((notification) => {
                    window.$dispatch("filament-notification", {
                        title: notification.title,
                        body: notification.message,
                        status: "success",
                        duration: 5000
                    });
                });
        ');
    }
}
