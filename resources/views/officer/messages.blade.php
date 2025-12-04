@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="lg:grid lg:grid-cols-12 lg:gap-x-5">

        <!-- Message List Sidebar -->
        <aside class="py-6 px-2 sm:px-6 lg:py-0 lg:px-0 lg:col-span-3">
            <div class="bg-white shadow rounded-lg">

                <!-- Search -->
                <div class="p-4 border-b border-gray-200">
                    <div class="relative rounded-md shadow-sm">
                        <input type="text"
                               class="block w-full pr-10 sm:text-sm border-gray-300 rounded-md
                                      focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="Search messages...">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Message List -->
                <nav class="overflow-y-auto" style="max-height: 32rem;">
                    <ul role="list" class="relative divide-y divide-gray-200">

                        @forelse ($threads as $thread)
                            <li>
                                <a href="{{ route('officer.messages.show', $thread->case_id) }}"
                                    class="relative block py-5 px-4 hover:bg-gray-50 cursor-pointer
                                        {{ isset($currentCase) && $currentCase->case_id === $thread->case_id ? 'bg-indigo-50' : '' }}">

                                    <div class="flex justify-between space-x-3">
                                        <div class="min-w-0 flex-1">
                                            <h2 class="text-sm font-medium text-gray-900">
                                                Case #{{ $thread->case_id }}
                                            </h2>
                                        </div>

                                        <time class="flex-shrink-0 text-sm text-gray-500">
                                            {{ optional($thread->messages->first())->created_at?->diffForHumans() ?? '' }}
                                        </time>
                                    </div>

                                    <div class="mt-1">
                                        <p class="text-sm text-gray-600 line-clamp-2">
                                            {{ optional($thread->messages->first())->message ?? 'No messages yet.' }}
                                        </p>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="p-4 text-gray-500">No assigned cases.</li>
                        @endforelse

                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Chat Window -->
        <div class="space-y-6 sm:px-6 lg:px-0 lg:col-span-9">
            <div class="bg-white shadow rounded-lg min-h-[36rem] flex flex-col">

                <!-- Thread Header -->
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    @if ($currentCase)
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                Case #{{ $currentCase->case_id }} – {{ $currentCase->title }}
                            </h3>

                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                bg-green-100 text-green-800">
                                {{ ucfirst($currentCase->status) }}
                            </span>
                        </div>
                    @else
                        <h3 class="text-lg font-medium text-gray-600 text-center py-4">
                            Select a case to start messaging.
                        </h3>
                    @endif
                </div>

                <!-- Message Thread -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4">

                    @if ($currentCase)
                        @foreach ($messages as $msg)
                            <div class="flex items-start space-x-4
                                {{ $msg->sender_id == Auth::id() ? 'justify-end flex-row-reverse space-x-reverse' : '' }}">

                                <!-- Avatar -->
                                <div class="flex-shrink-0">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full
                                        {{ $msg->sender_id == Auth::id() ? 'bg-indigo-600' : 'bg-gray-500' }}">
                                        <span class="text-sm font-medium text-white">
                                            {{ strtoupper(substr($msg->sender->name ?? 'U', 0, 1)) }}
                                        </span>
                                    </span>
                                </div>

                                <!-- Message Bubble -->
                                <div class="flex-1 rounded-lg px-4 py-2
                                    {{ $msg->sender_id == Auth::id() ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-900' }}">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium">
                                            {{ $msg->sender->name ?? 'Unknown' }}
                                        </span>
                                        <span class="text-sm opacity-70">
                                            {{ $msg->created_at->format('g:i A') }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-sm">{{ $msg->message }}</p>
                                </div>

                            </div>
                        @endforeach
                    @endif

                </div>

                <!-- Message Input -->
                @if ($currentCase)
                    <div class="border-t border-gray-200 p-4">
                        <form action="{{ route('officer.messages.store', $currentCase->case_id) }}"
                              method="POST"
                              class="flex space-x-3">
                            @csrf

                            <div class="flex-1">
                                <textarea name="message" rows="1" required
                                    class="block w-full rounded-md border-gray-300 shadow-sm
                                           focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    placeholder="Type your message..."></textarea>
                            </div>

                            <button type="submit"
                                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2
                                       text-sm font-medium text-white hover:bg-indigo-700">
                                Send
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
