<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationsWidget extends Widget
{
    protected static string $view = 'filament.widgets.notifications-widget';
    
    protected int | string | array $columnSpan = 'full';

    public function getViewData(): array
    {
        return [
            'notifications' => $this->getNotifications(),
            'unreadCount' => $this->getUnreadCount(),
        ];
    }

    protected function getNotifications()
    {
        $notifications = DatabaseNotification::where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return $notifications->map(function ($notification) {
            $data = $notification->data;
            return [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Thông báo',
                'message' => $data['message'] ?? '',
                'order_id' => $data['order_id'] ?? null,
                'table_name' => $data['table_name'] ?? '',
                'table_code' => $data['table_code'] ?? '',
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at,
            ];
        });
    }

    protected function getUnreadCount(): int
    {
        return DatabaseNotification::where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->whereNull('read_at')
            ->count();
    }
}

