// Filament Admin Realtime Notifications using Pusher

document.addEventListener('DOMContentLoaded', function() {
    // Kiểm tra xem có đang ở trang admin không
    if (!window.location.pathname.startsWith('/admin')) {
        return;
    }

    // Import Pusher
    import('pusher-js').then(({ default: Pusher }) => {
        // Initialize Pusher
        const pusher = new Pusher(import.meta.env.VITE_PUSHER_APP_KEY, {
            cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
            forceTLS: true
        });

        console.log('Filament notifications: Pusher initialized');

        // Subscribe to admin notifications channel
        const channel = pusher.subscribe('admin-notifications');

        channel.bind('Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', function(data) {
            console.log('New notification received:', data);
            
            // Hiển thị Filament notification
            if (window.dispatchLivewireEvent) {
                window.dispatchLivewireEvent('open-modal', 'filament-notifications');
            }
            
            // Hiển thị browser notification nếu được phép
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(data.title || 'Thông báo mới', {
                    body: data.message || 'Có thông báo mới từ hệ thống',
                    icon: '/favicon.ico',
                    badge: '/favicon.ico',
                });
            }
            
            // Trigger Filament notification
            $wireui.notify({
                title: data.title || 'Thông báo mới',
                description: data.message || 'Có thông báo mới từ hệ thống',
                icon: 'success',
                timeout: 5000,
            });
        });

        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    });
});

