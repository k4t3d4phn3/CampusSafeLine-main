@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 p-6">
    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                Reporter Dashboard
            </h1>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            
            {{-- Total Reports --}}
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Reports Submitted</p>
                <p class="text-3xl font-bold text-gray-800 dark:text-gray-100 mt-2">
                    {{ $cases->count() }}
                </p>
            </div>

            {{-- Pending --}}
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500 dark:text-gray-400">Pending</p>
                <p class="text-3xl font-bold text-yellow-600 mt-2">
                    {{ $cases->where('status', 'pending')->count() }}
                </p>
            </div>

            {{-- Resolved --}}
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500 dark:text-gray-400">Resolved</p>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    {{ $cases->where('status', 'resolved')->count() }}
                </p>
            </div>

            {{-- Last Activity --}}
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-sm text-gray-500 dark:text-gray-400">Last Activity</p>
                <p class="text-lg font-semibold text-gray-800 dark:text-gray-100 mt-2">
                    @php
                        $lastCase = $cases->sortByDesc('updated_at')->first();
                    @endphp
                    {{ $lastCase?->updated_at?->diffForHumans() ?? 'No activity' }}
                </p>
            </div>
        </div>

        {{-- Cases List --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">

            <div class="p-4 border-b dark:border-gray-700 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Your Reported Cases</h2>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $cases->count() }} total
                </span>
            </div>

            <table class="w-full text-left border-collapse">
              <thead class="bg-gray-200 dark:bg-gray-700">
    <tr>
        <th class="p-3">Case ID</th>
        <th class="p-3">Category</th>
        <th class="p-3">Status</th>
        <th class="p-3">Assigned Officer</th> {{-- New column --}}
        <th class="p-3">Last Updated</th>
        <th class="p-3 text-right">Actions</th>
    </tr>
</thead>
<tbody>
    @forelse ($cases as $case)
        <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900 transition">
            <td class="p-3 font-semibold text-gray-800 dark:text-gray-100">
                #{{ $case->case_id }}
            </td>
            <td class="p-3 text-gray-700 dark:text-gray-300">
                {{ $case->category }}
            </td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-sm
                    {{ $case->status == 'resolved' 
                        ? 'bg-green-100 text-green-700' 
                        : 'bg-yellow-100 text-yellow-700' }}">
                    {{ ucfirst($case->status) }}
                </span>
            </td>
            <td class="p-3 text-gray-700 dark:text-gray-300"> {{-- Assigned Officer --}}
                {{ $case->officer?->name ?? 'Unassigned' }}
            </td>
            <td class="p-3 text-gray-700 dark:text-gray-300">
                {{ $case->updated_at?->diffForHumans() ?? 'N/A' }}
            </td>
            <td class="p-3 text-right">
                <a href="{{ route('reporter.view', $case->id) }}" 
                   class="text-blue-600 hover:underline dark:text-blue-400">
                   View
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="p-4 text-center text-gray-500 dark:text-gray-400">
                No reports yet.
            </td>
        </tr>
    @endforelse
</tbody>

            </table>

        </div>

    </div>
</div>
@endsection
