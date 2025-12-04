<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseReport;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Auth;

class ReporterDashboardController extends Controller
{
    /**
     * Display the reporter dashboard.
     */
   public function index()
{
    // Returns a collection of cases
    $cases = CaseReport::where('reporter_id', auth()->id())
                ->with('officer')
                ->orderBy('updated_at', 'desc')
                ->get();

    return view('reporter.dashboard', compact('cases'));
}


    /**
     * Show a specific case (only for the owner).
     */
    public function viewCase(int $id)
    {
        $case = CaseReport::with([
                'messages',
                'evidences',
                'officer'
            ])
            ->where('id', $id)
            ->where('reporter_id', Auth::id())
            ->firstOrFail();

        return view('reporter.view-case', compact('case'));
    }
}
