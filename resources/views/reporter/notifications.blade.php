@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-2xl mx-auto p-6 min-h-[70vh]">
    <h2 class="text-xl font-bold mb-4">Notifications</h2>

    <!-- Mark All as Read Button -->
    <div class="flex justify-end mb-4">
        <form action="{{ route('reporter.notifications.markAllAsRead') }}" method="POST">
            @csrf
            <button class="px-3 py-1 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">
                Mark All as Read
            </button>
        </form>
    </div>

    <!-- Notification List -->
    <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
        <ul>
            @forelse($user_notifications as $notification)
                <li class="mb-2 flex justify-between items-center border-b border-gray-200 p-2">
                    <span>{{ $notification->content }}</span>
                    
                    <div class="flex items-center space-x-2">
                        @if(!$notification->is_read)
                            <form action="{{ route('user_notifications.markAsRead', $notification->id) }}" method="POST">
                                @csrf
                                <button class="text-xs bg-red-600 text-white rounded px-2 py-1 hover:bg-red-700">
                                    New
                                </button>
                            </form>
                        @endif
                        <span class="text-gray-400 text-xs">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                </li>
            @empty
                <li class="text-gray-500 p-2">No notifications.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
