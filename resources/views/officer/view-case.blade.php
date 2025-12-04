@extends('layouts.app')

@section('title', 'Case Details')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">

        <!-- Header with Back and Messages Icon -->
        <div class="flex items-center justify-between mb-6">
            <a href="{{ route('officer.cases') }}" 
               class="flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                &larr; Back
            </a>

         <div class="flex items-center space-x-2">
    <span class="text-gray-500 dark:text-gray-400 font-semibold">Messages</span>
    <a href="{{ route('officer.messages', $case->case_id) }}" 
       class="p-2 bg-indigo-600 text-white rounded-full hover:bg-indigo-500 transition flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2H7l-4 4V10a2 2 0 012-2h2"/>
        </svg>
    </a>
</div>

        </div>

        <!-- Page Title -->
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white text-center mb-2">
            Case Details
        </h2>
        <p class="text-gray-500 dark:text-gray-400 text-center mb-6">
            Full information and attached evidence
        </p>

        <!-- Case Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Case ID:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $case->case_id ?? 'N/A' }}</p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Category:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ ucfirst($case->category ?? 'N/A') }}</p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Location:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $case->location ?? 'N/A' }}</p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Incident Date:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100">
                    {{ optional($case->incident_date)->format('F j, Y, g:i A') ?? 'N/A' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Description:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100 leading-relaxed">
                    {{ $case->description ?? 'No description provided.' }}
                </p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Assigned Officer:</span>
                <p class="mt-1 text-gray-900 dark:text-gray-100">
                    {{ $case->officer->name ?? 'Unassigned' }}
                </p>
            </div>

            <div>
                <span class="font-semibold text-gray-700 dark:text-gray-300">Status:</span>
                <span class="inline-block px-3 py-1 rounded-full font-medium
                    @if($case->status === 'open') bg-green-100 text-green-700
                    @elseif($case->status === 'in-progress') bg-yellow-100 text-yellow-700
                    @elseif($case->status === 'closed') bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300
                    @else bg-gray-100 dark:bg-gray-700 dark:text-gray-300
                    @endif">
                    {{ ucfirst($case->status ?? 'N/A') }}
                </span>
            </div>
        </div>

        <!-- Evidence Section -->
        <div class="mb-6">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Evidence</h3>
            @if($case->evidence?->count())
                <ul class="space-y-1">
                    @foreach($case->evidence as $e)
                        <li>
                            <a href="{{ asset('storage/' . $e->file_path) }}" target="_blank" 
                               class="text-blue-600 dark:text-blue-400 hover:underline">
                               {{ $e->file_name ?? 'Download' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">No evidence uploaded.</p>
            @endif
        </div>

        <!-- Messages Section -->
        <div id="messages-section" class="mb-6">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">Messages</h3>
            @if($case->messages?->count())
                <div class="space-y-2 max-h-72 overflow-y-auto">
                    @foreach($case->messages as $msg)
                        <div class="p-3 border rounded-lg bg-gray-50 dark:bg-gray-700">
                            <div class="flex justify-between items-start">
                                <strong class="text-gray-800 dark:text-gray-200">{{ $msg->user->name ?? 'Unknown' }}</strong>
                                <span class="text-xs text-gray-400 dark:text-gray-300">
                                    {{ optional($msg->created_at)->diffForHumans() }}
                                </span>
                            </div>
                            <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $msg->content }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 italic">No messages yet.</p>
            @endif
        </div>

        <!-- Last Updated -->
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 text-center">
            Last updated: {{ optional($case->updated_at)->diffForHumans() ?? 'N/A' }}
        </p>
    </div>
</div>
@endsection
