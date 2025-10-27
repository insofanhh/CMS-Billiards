@php
    $pusherKey = env('VITE_PUSHER_APP_KEY', 'de55bb0e573c7bb44631');
    $pusherCluster = env('VITE_PUSHER_APP_CLUSTER', 'ap1');
@endphp

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
(function() {
    const pusher = new Pusher('{{ $pusherKey }}', {
        cluster: '{{ $pusherCluster }}',
        encrypted: true
    });

    const adminChannel = pusher.subscribe('admin-notifications');
    
    adminChannel.bind('Illuminate\\Notifications\\Events\\BroadcastNotificationCreated', function(data) {
        console.log('New realtime notification:', data);
        
        // Cập nhật badge số lượng
        const badge = document.querySelector('[data-notification-badge]');
        if (badge) {
            let count = parseInt(badge.textContent || '0');
            badge.textContent = count + 1;
            badge.classList.remove('hidden');
        }
        
        // Thêm notification vào dropdown
        const notificationsList = document.querySelector('[data-notifications-list]');
        if (notificationsList) {
            const notificationItem = document.createElement('a');
            notificationItem.href = data.order_id ? `/admin/orders/${data.order_id}` : '#';
            notificationItem.className = 'block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 bg-blue-50 dark:bg-blue-900';
            notificationItem.innerHTML = `
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${data.title || 'Thông báo mới'}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">${data.message || 'Có thông báo mới'}</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Vừa xong</p>
                    </div>
                </div>
            `;
            notificationsList.insertBefore(notificationItem, notificationsList.firstChild);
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
        
        // Browser notification
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(data.title || 'Thông báo mới', {
                body: data.message || 'Có thông báo mới từ hệ thống',
                icon: '/favicon.ico'
            });
        }
    });
    
    console.log('Pusher connected for admin notifications');
})();
</script>

