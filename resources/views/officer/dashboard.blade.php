@extends('layouts.app')

@section('title', 'Officer Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="bg-white shadow rounded-lg p-5 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-indigo-600 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 17v-6h13v6a2 2 0 01-2 2H9a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div class="ml-5 flex-1">
                    <p class="text-sm text-gray-500">Total Assigned Cases </p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_cases'] }}</p>
                </div>
            </div>
        </div>
              <div class="bg-white shadow rounded-lg p-5 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v3m0 4h.01M5.07 19h13.86a2 2 0 001.74-3l-6.93-12a2 2 0 00-3.48 0l-6.93 12a2 2 0 001.74 3z" />
                    </svg>
                </div>
                <div class="ml-5 flex-1">
                    <p class="text-sm text-gray-500">Pending Cases</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending'] ?? 0 }}</p>
                </div>
            </div>
        </div>


      
        <div class="bg-white shadow rounded-lg p-5 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-5 flex-1">
                    <p class="text-sm text-gray-500">In Progress</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['in_progress'] }}</p>
                </div>
            </div>
        </div>

        <!-- Resolved This Month -->
        <div class="bg-white shadow rounded-lg p-5 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                </div>
                <div class="ml-5 flex-1">
                    <p class="text-sm text-gray-500">Resolved This Month</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $stats['resolved_this_month'] }}</p>
                </div>
            </div>
        </div>

       
  
    </div>


    <!-- Recent Activity -->
  <div class="bg-white shadow rounded-lg p-6 mt-10">
        <h2 class="text-lg font-semibold text-gray-900 mb-6">Recent Assigned Cases</h2>

        <ul class="space-y-6">
            @forelse ($recent_cases->take(3) as $case)
                <li class="relative flex space-x-4">
                    <!-- Circle Icon -->
                    <div class="flex-shrink-0">
                        <span class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold">
                            C
                        </span>
                    </div>

                    <!-- Case Info -->
                    <div class="flex-1">
                        <p class="text-sm text-gray-700">
                            Case <span class="font-semibold">{{ $case->case_id }}</span>
                        </p>
                        <p class="text-xs text-gray-500">
                            Status: <span class="font-medium">{{ ucfirst($case->status) }}</span>
                        </p>
                    </div>

                    <!-- Time -->
                    <div class="text-xs text-gray-500 whitespace-nowrap">
                        <time>{{ $case->updated_at->diffForHumans() }}</time>
                    </div>
                </li>
            @empty
                <p class="text-gray-500 text-sm">No recent activity.</p>
            @endforelse
        </ul>

        @if($recent_cases->count() > 3)
            <div class="mt-4 text-right">
                <a href="{{ route('officer.cases') }}"
                   class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">
                    See More →
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
