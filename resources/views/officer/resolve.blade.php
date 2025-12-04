@extends('layouts.app')

@section('title', 'Resolve Case')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <h1 class="text-2xl font-semibold text-gray-800 mb-6">
        Resolve Case #{{ $case->case_id }}
    </h1>

    <div class="bg-white shadow rounded-lg p-6 space-y-6">

        <!-- Case Summary -->
        <div>
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Case Details</h2>
            <p><strong>Category:</strong> {{ $case->category }}</p>
            <p><strong>Location:</strong> {{ $case->location }}</p>
            <p><strong>Reported:</strong> {{ $case->created_at->format('M d, Y') }}</p>
        </div>

        <hr>

        <!-- Resolution Form -->
        <form method="POST" action="{{ route('officer.cases.resolve.submit', $case->case_id) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Resolution Notes</label>
                <textarea name="resolution_notes" rows="5"
                    class="mt-1 w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Describe how this case was resolved..." required></textarea>

                @error('resolution_notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-2 text-white rounded-lg bg-green-600 hover:bg-green-700 font-medium">
                Mark as Resolved
            </button>
        </form>

        <a href="{{ route('officer.cases.showCase', $case->case_id) }}"
            class="block text-center mt-4 text-sm text-gray-600 hover:underline">
            ← Back to Case
        </a>

    </div>
</div>
@endsection
