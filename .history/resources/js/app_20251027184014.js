import './bootstrap';

// Pusher configuration for admin notifications
if (window.location.pathname.startsWith('/admin')) {
    import('pusher-js').then(({ default: Pusher }) => {
        const pusher = new Pusher(import.meta.env.VITE_PUSHER_APP_KEY, {
            cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER
        });

        // Subscribe to admin notifications channel
        const adminChannel = pusher.subscribe('admin-notifications');
        
        adminChannel.bind('Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', function(data) {
            console.log('New admin notification:', data);
            
            // Show browser notification if supported
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(data.title || 'Thông báo mới', {
                    body: data.message || 'Có thông báo mới từ hệ thống',
                    icon: '/favicon.ico'
                });
            }
            
            // Trigger Filament notification
            if (window.Filament && window.Filament.notification) {
                window.Filament.notification()
                    .title(data.title || 'Thông báo mới')
                    .body(data.message || 'Có thông báo mới từ hệ thống')
                    .success()
                    .persistent()
                    .send();
            }
        });
        
        // Listen for service added events
        adminChannel.bind('service.added', function(data) {
            console.log('Service added notification:', data);
            
            // Show browser notification
            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification(data.title || 'Dịch vụ mới', {
                    body: data.message || 'Có dịch vụ mới được thêm',
                    icon: '/favicon.ico'
                });
            }
            
            // Trigger Filament notification
            if (window.Filament && window.Filament.notification) {
                window.Filament.notification()
                    .title(data.title || 'Dịch vụ mới')
                    .body(data.message || 'Có dịch vụ mới được thêm')
                    .info()
                    .persistent()
                    .send();
            }
        });

        // Request notification permission
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    });
}
