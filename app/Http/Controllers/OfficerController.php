<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OfficerController extends Controller
{
  public function dashboard()
{
    $officerId = auth()->id();

    $stats = [
        'new' => CaseReport::where('status', 'new')
                    ->where('assigned_officer_id', $officerId)
                    ->count(),

        'pending' => CaseReport::where('status', 'pending')
                            ->where('assigned_officer_id', $officerId)
                            ->count(),

        'in_progress' => CaseReport::where('status', 'in_progress')
                                ->where('assigned_officer_id', $officerId)
                                ->count(),

                            
        'resolved_this_month' => CaseReport::where('status', 'resolved')
                                    ->where('assigned_officer_id', $officerId)
                                    ->whereMonth('updated_at', now()->month)
                                    ->count(),

// 'total_cases_month' => CaseReport::where('assigned_officer_id', $officerId)
//                         ->whereYear('updated_at', now()->year)
//                         ->whereMonth('updated_at', now()->month)
//                         ->count(),

'total_cases' => CaseReport::where('assigned_officer_id', $officerId)
                        ->count(),

];
   

    $recent_cases = CaseReport::where('assigned_officer_id', $officerId)
                        ->latest()
                        ->take(5)
                        ->get();

    return view('officer.dashboard', compact('stats', 'recent_cases'));
}

    /**
     * List Cases assigned to the currently logged-in officer
     * + Filtering
     */
    
public function cases(Request $request)
{
    $officerId = Auth::id();

    $query = CaseReport::where('assigned_officer_id', $officerId);

    // Search filter
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('case_id', 'like', '%' . $request->search . '%')
              ->orWhere('category', 'like', '%' . $request->search . '%')
              ->orWhere('location', 'like', '%' . $request->search . '%');
        });
    }

    // Status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Category filter
    if ($request->filled('category')) {
        $query->whereRaw('LOWER(category) = ?', [strtolower($request->category)]);
    }

    // Sorting
    if ($request->filled('sort')) {
        if ($request->sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($request->sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        }
    } else {
        $query->orderBy('created_at', 'desc');
    }

    $cases = $query->paginate(10)->withQueryString();

    return view('officer.cases', compact('cases'));
}


    /**
     * Show Case Details
     * Ensure officer can ONLY access their assigned cases
     */
    public function showCase(CaseReport $case)
    {
        if ($case->assigned_officer_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this case.');
        }

        $case->load([
            'messages',
            'evidences',
            'reporter',
            'assignedOfficer'
        ]);

        return view('officer.view-case', compact('case'));
    }

    /**
     * Update Case Status + Notes
     */
    public function update(Request $request, CaseReport $case)
    {
        if ($case->assigned_officer_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'status'         => 'required|in:new,in_progress,resolved,closed',
            'internal_notes' => 'nullable|string|max:10000',
        ]);

        DB::beginTransaction();

        try {
            $oldStatus = $case->status;

            $case->update($validated);

            if ($oldStatus !== $case->status) {
                Message::create([
                    'case_report_id' => $case->id,
                    'sender_id'      => Auth::id(),
                    'message'        => "Status updated to: {$case->status}",
                    'is_internal'    => true,
                ]);
            }

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update case.']);
        }

        return back()->with('success', 'Case updated successfully.');
    }

    /**
     * Messages Inbox for Officer
     * (Only messages from cases assigned to the officer)
     */
    public function messages()
    {
        $officerId = Auth::id();

        $messages = Message::whereHas('case', function ($query) use ($officerId) {
                $query->where('assigned_officer_id', $officerId);
            })
            ->with('case')
            ->latest()
            ->paginate(50);

        return view('officer.messages', compact('messages'));
    }
/**
 * Show Resolve Case Page
 */
public function resolve($caseId)
{
    $case = CaseReport::findOrFail($caseId);

    if ($case->assigned_officer_id !== Auth::id()) {
        abort(403, 'Unauthorized access to this case.');
    }

    return view('officer.resolve', compact('case'));
}

/**
 * Submit Case Resolution
 */
public function resolveSubmit(Request $request, $case_id)
{
    $request->validate([
        'resolution_type' => 'required|string',
        'resolution_notes' => 'required|string',
        'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $case = CaseReport::findOrFail($case_id);

    // Handle evidence upload
    $evidencePath = null;
    if ($request->hasFile('evidence')) {
        $evidencePath = $request->file('evidence')->store('evidence', 'public');
    }

    // Update case
    $case->update([
        'resolution_type' => $request->resolution_type,
        'resolution_notes' => $request->resolution_notes,
        'evidence' => $evidencePath,
        'status' => 'Resolved',
        'resolved_at' => now(),
    ]);

    return redirect()
        ->route('officer.cases.showCase', $case_id)
        ->with('success', 'Case has been successfully resolved.');
}
}