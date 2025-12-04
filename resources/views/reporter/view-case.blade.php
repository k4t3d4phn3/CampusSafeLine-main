@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center py-10 px-4 bg-gray-50 dark:bg-gray-900">

    <!-- Header: Back + Chat -->
    <div class="w-full max-w-4xl flex justify-between items-center mb-10">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="flex items-center text-blue-600 hover:text-blue-800 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </a>

        <!-- Open Chat Button -->
        <a href="{{ route('reporter.chat', $case->id) }}" class="inline-flex items-center p-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" title="Open Chat">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-5-5H3V3h18v10h-2l-5 5z" />
            </svg>
        </a>
    </div>

    <!-- Page Title -->
    <div class="text-center mb-10 max-w-3xl">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">
            Case Details
        </h2>
        <p class="text-gray-500 dark:text-gray-400 mt-1">
            Full information and attached evidence
        </p>
    </div>

    <!-- Case Information Card -->
    <div class="w-full max-w-4xl bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 border border-gray-100 dark:border-gray-700 transition hover:shadow-2xl mb-8">
        <div class="flex items-center gap-3 mb-6 justify-center">
            <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Case Information</h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-1">
                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Case ID</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $case->case_id }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Category</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $case->category }}</p>
            </div>

            <div class="space-y-1">
                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Status</p>
                <span class="px-3 py-1 text-sm rounded-full font-medium
                    @if($case->status === 'open') bg-green-100 text-green-700
                    @elseif($case->status === 'in-progress') bg-yellow-100 text-yellow-700
                    @else bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300
                    @endif">
                    {{ ucfirst($case->status) }}
                </span>
            </div>

            <div class="space-y-1">
                <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Assigned Officer</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $case->officer->name ?? 'Unassigned' }}</p>
            </div>
        </div>

        <div class="mt-6">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Description</p>
            <p class="mt-1 text-gray-800 dark:text-gray-100 leading-relaxed">{{ $case->description }}</p>
        </div>

        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4 text-center">
            Last updated: {{ $case->updated_at->diffForHumans() }}
        </p>
    </div>

    <!-- Evidence Section -->
    <div class="w-full max-w-4xl bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl border border-gray-100 dark:border-gray-700 hover:shadow-2xl transition mb-8">
        <div class="flex items-center gap-3 mb-5 justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553 2.276A2 2 0 0121 14.105V19a2 2 0 01-2 2h-1m-6-9l4.553-2.276A2 2 0 0017 7.895V3a2 2 0 00-2-2H9a2 2 0 00-2 2v4.895a2 2 0 001.447 1.829L13 10zm0 0v11m-6-6h12"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Evidence</h3>
        </div>

        @if($case->evidences->count() > 0)
            <div class="space-y-3">
                @foreach($case->evidences as $evidence)
                    <a href="{{ asset('storage/' . $evidence->file_path) }}" target="_blank"
                       class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553 2.276A2 2 0 0121 14.105V19a2 2 0 01-2 2h-1m-6-9l4.553-2.276A2 2 0 0017 7.895V3a2 2 0 00-2-2H9a2 2 0 00-2 2v4.895a2 2 0 001.447 1.829L13 10zm0 0v11m-6-6h12"/>
                            </svg>
                            <span class="text-blue-700 dark:text-blue-300 font-medium">View Evidence</span>
                        </div>
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 3l7 7-7 7M21 10H3"/>
                        </svg>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400 italic text-center">No evidence uploaded.</p>
        @endif
    </div>

</div>
@endsection
