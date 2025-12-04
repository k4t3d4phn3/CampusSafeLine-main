@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <a href="{{ url()->previous() }}" class="flex items-center text-blue-600 hover:text-blue-800 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </a>

        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 text-center flex-1">
            Case Chat
        </h2>

        <div class="w-16"></div>
    </div>

    {{-- Select Case --}}
    <div class="mb-4">
        <form id="select-case-form" action="{{ route('reporter.chat.selectCase') }}" method="GET">
            <label for="case_id" class="block mb-1 font-semibold text-gray-700 dark:text-gray-200">Select Case:</label>
            <select name="case_id" id="case_id"
                    onchange="document.getElementById('select-case-form').submit()"
                    class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <option value="">-- Choose a case --</option>
                @foreach($cases as $case)
                    <option value="{{ $case->id }}" {{ (isset($currentCase) && $currentCase->id == $case->id) ? 'selected' : '' }}>
                        #{{ $case->case_id }} - {{ ucfirst($case->category) }} ({{ ucfirst($case->status) }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if(isset($currentCase))
        {{-- Chat Messages --}}
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-6 h-64 overflow-y-auto">
            @forelse($messages as $message)
                <div class="mb-2">
                    <span class="font-semibold">
                        {{ $message->is_internal ? ($message->sender->name ?? 'User') : '' }}:
                    </span>

                    <span>{{ $message->message }}</span>
                    <span class="text-xs text-gray-400">
                        ({{ $message->created_at->diffForHumans() }})
                    </span>
                </div>
            @empty
                <div class="text-gray-500">No messages yet.</div>
            @endforelse
        </div>

        {{-- Chat Input --}}
        <form action="{{ route('reporter.chat.send', $currentCase->id) }}" method="POST" class="flex space-x-2">
            @csrf
            <input type="text" name="message" placeholder="Type your message..."
                   class="flex-1 border rounded px-3 py-2 dark:bg-gray-700 dark:text-white"
                   required>
            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                Send
            </button>
        </form>
    @endif

</div>
@endsection
