@extends('layouts.app')

@section('title', 'Resolve Case')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-32">

    <h1 class="text-2xl font-semibold text-gray-800 mb-6">
        Resolve Case #{{ $case->case_id }}
    </h1>

    <div class="bg-white shadow-lg rounded-xl p-6 space-y-6">

        <div class="flex justify-between mb-4">
            <a href="{{ route('officer.cases.showCase', $case->case_id) }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-100 rounded-lg hover:bg-indigo-200 hover:text-indigo-700 transition duration-200 shadow-sm">
                ← Back to Case
            </a>

            <a href="{{ route('officer.cases.showCase', ['case' => $case->case_id]) }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 bg-red-100 rounded-lg hover:bg-red-200 hover:text-red-700 transition duration-200 shadow-sm">
                View Case
            </a>
        </div>

        <h2 class="text-lg font-semibold text-gray-700 mt-4 mb-2">Case Details</h2>
        <p><strong>Category:</strong> {{ $case->category }}</p>
        <p><strong>Location:</strong> {{ $case->location }}</p>
        <p><strong>Reported:</strong> {{ $case->created_at->format('M d, Y') }}</p>

        <hr class="border-gray-300">

        <form method="POST"
      action="{{ route('officer.cases.resolve.submit', $case->case_id) }}"
      enctype="multipart/form-data"
      class="space-y-4">

    @csrf

    <!-- Resolution Type -->
    <div>
        <label class="block text-sm font-medium text-gray-700">Resolution Type</label>
        <select name="resolution_type" required
            class="mt-1 w-full border border-gray-300 rounded-lg p-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            
            <option value="">-- Select Resolution Type --</option>
            <option value="Fixed by Maintenance">Fixed by Maintenance</option>
            <option value="Officer Intervention">Officer Intervention</option>
            <option value="Referred to Another Department">Referred to Another Department</option>
            <option value="Documentation Only">Documentation Only</option>
            <option value="No Further Action Needed">No Further Action Needed</option>
        </select>
    </div>

    <!-- Evidence Upload -->
    <div>
        <label class="block text-sm font-medium text-gray-700">Upload Evidence</label>
        <input type="file"
               name="evidence"
               accept="image/*, .pdf"
               class="mt-1 w-full border border-gray-300 rounded-lg p-2 shadow-sm" />
    </div>

    <!-- Notes -->
    <div>
        <label class="block text-sm font-medium text-gray-700">Resolution Notes</label>
        <textarea name="resolution_notes"
                  rows="5"
                  required
                  class="mt-1 w-full border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                  placeholder="Describe how this case was resolved..."></textarea>
    </div>

    <div class="text-center">
        <button type="submit"
            class="px-4 py-2 text-sm font-medium rounded-md bg-indigo-600 text-white hover:bg-indigo-700 transition">
            Mark as Resolved
        </button>
    </div>

</form>


    </div>
</div>
@endsection
