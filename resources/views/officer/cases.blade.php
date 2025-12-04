@extends('layouts.app')

@section('title', 'Case Management')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Case Management</h1>

        <form method="GET" class="flex items-center gap-2">
            <input type="text" name="search"
                value="{{ request('search') }}"
                class="w-40 rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                placeholder="Search...">

            <button type="submit"
                class="px-3 py-1 text-sm font-medium rounded-md bg-indigo-600 text-white hover:bg-indigo-700">
                Search
            </button>
        </form>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow sm:rounded-lg p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">

            <select name="status" class="rounded-md border-gray-300 text-sm">
                <option value="">Status</option>
                <option value="isNew" {{ request('status')=='isNew' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ request('status')=='resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>Pending</option>
            </select>

            <select name="category" class="rounded-md border-gray-300 text-sm">
                <option value="">Category</option>
                <option value="harassment" {{ request('category')=='harassment' ? 'selected' : '' }}>Harassment</option>
                <option value="theft" {{ request('category')=='theft' ? 'selected' : '' }}>Theft</option>
                <option value="vandalism" {{ request('category')=='vandalism' ? 'selected' : '' }}>Vandalism</option>
                <option value="other" {{ request('category')=='other' ? 'selected' : '' }}>Other</option>
            </select>

            <select name="sort" class="rounded-md border-gray-300 text-sm">
                <option value="">Sort</option>
                <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Newest</option>
                <option value="oldest" {{ request('sort')=='oldest' ? 'selected' : '' }}>Oldest</option>
            </select>

            <button class="col-span-full mt-1 w-full py-2 text-sm rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                Apply Filters
            </button>
        </form>
    </div>
<!-- Case List -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    @forelse($cases as $case)
    <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-5 border border-gray-100">

        <!-- Case Header -->
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-semibold text-indigo-700">
                Case #{{ $case->case_id }}
            </h2>

            <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                @if($case->status=='new') bg-blue-100 text-blue-800
                @elseif($case->status=='in_progress') bg-yellow-100 text-yellow-800
                @elseif($case->status=='resolved') bg-green-100 text-green-800
                @else bg-gray-200 text-gray-700 @endif">
                {{ ucfirst(str_replace('_',' ', $case->status)) }}
            </span>
        </div>

        <!-- Case Body -->
        <div class="space-y-1 text-sm text-gray-600">
            <p><span class="font-medium text-gray-800">Category:</span> {{ $case->category ?? 'Unknown' }}</p>
            <p><span class="font-medium text-gray-800">Location:</span> {{ $case->location ?? 'N/A' }}</p>
            <p><span class="font-medium text-gray-800">Reported:</span> {{ $case->created_at->format('M d, Y') }}</p>
            </div>
<!-- Action Buttons -->
<div class="mt-4 flex gap-2">

    <!-- View Case -->
    <a href="{{ route('officer.cases.showCase', ['case' => $case->case_id]) }}"
        class="flex-1 text-center px-3 py-2 text-sm font-medium rounded-md bg-indigo-600 text-white hover:bg-indigo-700 transition">
        View Case
    </a>

    <!-- Resolve Case -->
    <a href="{{ route('officer.cases.resolve', ['case' => $case->case_id]) }}"
        class="flex-1 text-center px-3 py-2 text-sm font-medium rounded-md bg-green-600 text-white hover:bg-black-700 transition">
        Resolve Case
    </a>

</div>




    </div>
    @empty
    <div class="col-span-full p-6 text-center text-gray-500">
        No cases found.
    </div>
    @endforelse

</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $cases->links() }}
</div>

</div>
@endsection
