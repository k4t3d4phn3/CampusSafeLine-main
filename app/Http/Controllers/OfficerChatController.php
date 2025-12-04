<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\CaseReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficerChatController extends Controller
{
    /**
     * Show list of cases assigned to officer (no case selected)
     */
    public function index()
    {
        $officerId = Auth::id();

        // All cases assigned to this officer
        $threads = CaseReport::where('assigned_officer_id', $officerId)
            ->with(['messages' => fn($q) => $q->latest()])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('officer.messages', [
            'threads' => $threads,
            'currentCase' => null,
            'messages' => [],
        ]);
    }

    /**
     * Show messages of a specific case
     */
    public function show(CaseReport $case)
    {
        $officerId = Auth::id();

        // Restrict case if not assigned to officer
        if ($case->assigned_officer_id !== $officerId) {
            abort(403, 'Unauthorized access.');
        }

        // Sidebar threads
        $threads = CaseReport::where('assigned_officer_id', $officerId)
            ->with(['messages' => fn($q) => $q->latest()])
            ->orderBy('created_at', 'desc')
            ->get();

        // All messages for this selected case
        $messages = $case->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('officer.messages', [
            'threads' => $threads,
            'currentCase' => $case,
            'messages' => $messages,
        ]);
    }

    /**
     * Store a new message
     */
    public function store(Request $request, CaseReport $case)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $officerId = Auth::id();

        if ($case->assigned_officer_id !== $officerId) {
            abort(403, 'Unauthorized action.');
        }

        // Create message
        Message::create([
            'case_report_id' => $case->case_id,
            'sender_id' => $officerId,
            'message' => $request->message,
            'is_internal' => false,
        ]);

        
  return redirect()->route('officer.messages.show', $case->case_id);

    }
}
