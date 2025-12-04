<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReporterController extends Controller
{
    /**
     * Reporter Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Always show reports belonging to this user (anonymous or not)
        $cases = CaseReport::where('reporter_id', $user->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('reporter.dashboard', compact('user', 'cases'));
    }

    /**
     * Show Submit Report Form
     */
    public function create()
    {
        return view('reporter.submit-report');
    }

    /**
     * Store New Report + Evidence
     */
   public function store(Request $request)
{
    $request->validate([
        'type' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'incident_date' => 'required|date',
        'description' => 'required|string',
        'evidences.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf,mp4,mov|max:20480',
    ]);

    // Generate IDs
    $caseId = 'CR-' . strtoupper(Str::random(10));
    $pin = random_int(1000, 9999);
    $pinHash = bcrypt($pin);

    // ALWAYS SAVE reporter_id to allow dashboard tracking
    $reporterId = Auth::id();

    // Save "anonymous" flag separately
    $isAnonymous = $request->has('anonymous') ? 1 : 0;

    // Create Report
    $report = CaseReport::create([
        'case_id'       => $caseId,
        'pin_hash'      => $pinHash,
        'category'      => $request->type,
        'description'   => $request->description,
        'location'      => $request->location,
        'incident_date' => $request->incident_date,
        'reporter_id'   => $reporterId,
        'anonymous'     => $isAnonymous,
        'status'        => 'new',
    ]);

    // Evidence upload
    if ($request->hasFile('evidences')) {
        foreach ($request->file('evidences') as $file) {
            $path = $file->store("evidences/{$report->id}", 'public');

            $report->evidences()->create([
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getClientMimeType(),
                'file_size'     => $file->getSize(),
                'file_hash'     => hash_file('sha256', $file),
            ]);
        }
    }

    return redirect()->route('reporter.dashboard')
        ->with('success', "Report submitted successfully! Your PIN is: $pin");
}


    /**
     * View Report (only own reports)
     */
 
public function view($id)
{
    // Fetch the case that belongs to the logged-in reporter
    $case = \App\Models\CaseReport::where('id', $id)
        ->where('reporter_id', auth()->id())
        ->with('officer', 'evidences') // eager load relations
        ->firstOrFail(); // 404 if not found

    return view('reporter.view-case', compact('case'));
}

    /**
     * Show empty track form
     */
    public function trackForm()
    {
        return view('reporter.track-case');
    }

    /**
     * Show case details
     */

public function trackShow(Request $request)
{
    $request->validate([
        'case_id' => 'required|string',
    ]);

    $user = auth()->user();

    // Only fetch the case if it belongs to the logged-in user
    $case = CaseReport::where('case_id', $request->case_id)
        ->where('reporter_id', $user->id)
        ->first();

    if (!$case) {
        return redirect()->route('reporter.trackShow')
            ->with('error', 'Case not found or you are not authorized to view it.');
    }

    // Build timeline
    $timeline = collect([
        ['status' => 'Report Submitted', 'date' => $case->created_at],
    ]);

    if ($case->status !== 'new') {
        $timeline->push([
            'status' => ucfirst($case->status),
            'date' => $case->updated_at
        ]);
    }

    return view('reporter.track-case', compact('case', 'timeline'));
}
}
