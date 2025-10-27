@php
    $unreadCount = $this->getUnreadCount();
    $notifications = $this->getNotifications();
@endphp

<div x-data="{ open: false, unreadCount: {{ $unreadCount }} }" class="relative">
    <!-- Notification Bell -->
    <button 
        @click="open = !open"
        class="relative p-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 focus:outline-none"
    >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        
        @if($unreadCount > 0)
        <span class="absolute top-0 right-0 block h-4 w-4 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-900">
            <span class="absolute top-0 left-0 flex h-full w-full items-center justify-center text-[10px] font-bold text-white">
                {{ $unreadCount }}
            </span>
        </span>
        @endif
    </button>

    <!-- Notifications Dropdown -->
    <div 
        x-show="open"
        @click.away="open = false"
        x-transition
        class="absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 z-50"
        style="display: none;"
    >
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                Thông báo
            </h3>
            <span x-text="unreadCount" class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full"></span>
        </div>
        
        <div class="max-h-96 overflow-y-auto">
            @forelse($notifications as $notification)
            <a 
                href="{{ $notification['order_id'] ? '/admin/orders/' . $notification['order_id'] : '#' }}"
                @click="markAsRead('{{ $notification['id'] }}')"
                class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 {{ !$notification['read_at'] ? 'bg-blue-50 dark:bg-blue-900' : '' }}"
            >
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        @if(!$notification['read_at'])
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                        @else
                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ $notification['title'] }}
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            {{ $notification['message'] }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                            {{ $notification['created_at']->diffForHumans() }}
                        </p>
                    </div>
                </div>
            </a>
            @empty
            <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                Không có thông báo
            </div>
            @endforelse
        </div>
        
        <div class="p-2 border-t border-gray-200 dark:border-gray-700">
            <a href="/admin/orders" class="block text-center text-sm text-blue-600 dark:text-blue-400 hover:underline">
                Xem tất cả
            </a>
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/admin/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    });
}
</script>

