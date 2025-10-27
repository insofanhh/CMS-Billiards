import './bootstrap';

// Pusher configuration for admin notifications
if (window.location.pathname.startsWith('/admin')) {
    import('pusher-js').then(({ default: Pusher }) => {
        const pusher = new Pusher('de55bb0e573c7bb44631', {
            cluster: 'ap1'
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
            if (window.Filament) {
                window.Filament.notification()
                    .title(data.title || 'Thông báo mới')
                    .body(data.message || 'Có thông báo mới từ hệ thống')
                    .success()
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
