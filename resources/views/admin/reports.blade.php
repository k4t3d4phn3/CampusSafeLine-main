@extends('layouts.app')

@section('title', 'Reports Management')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Reports Management</h1>
        <p class="mt-2 text-sm text-gray-700">Assign reports to officers for investigation.</p>
    </div>

    <!-- Reports Table -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            
            <h3 class="text-lg font-medium text-gray-900 mb-4">All Reports</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Case ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assign To Officer</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($reports as $report)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->case_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->category }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $report->location }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm 
                                {{ $report->assigned_officer_id ? 'text-green-600' : 'text-red-600' }}">
                                {{ $report->assigned_officer_id ? 'Assigned' : 'Unassigned' }}
                            </td>

                            <!-- Assign Form -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <form action="{{ route('admin.reports.assign', $report->id) }}" method="POST">
                                    @csrf
                                    <!-- POST is enough; no PUT needed -->

                                    <select name="officer_id" required
                                        class="border border-gray-300 rounded-md p-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="">Select Officer</option>
                                      @foreach ($officers as $officer)
    <option value="{{ $officer->id }}"
        {{ $report->assigned_officer_id == $officer->id ? 'selected' : '' }}>
        {{ $officer->name }}
    </option>
@endforeach

                                    </select>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <button type="submit"
                                    class="px-4 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                                    Assign
                                </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection
