<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseReport;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class ReporterChatController extends Controller
{
public function index(Request $request)
{
    $cases = CaseReport::where('reporter_id', auth()->id())
        ->whereNull('deleted_at')
        ->get();

    $currentCase = null;
    $messages = collect();

    // If case_id is provided in query string
    if ($request->filled('case_id')) {
        $currentCase = CaseReport::where('reporter_id', auth()->id())
            ->where('id', $request->case_id)
            ->firstOrFail();

        $messages = $currentCase->messages()->whereNull('deleted_at')->get();
    }

    return view('reporter.chat', compact('cases', 'currentCase', 'messages'));
}

public function store(Request $request, $caseId)
{
    $user = auth()->user();
    $case = CaseReport::where('id', $caseId)
        ->where('reporter_id', $user->id)
        ->firstOrFail();

    $request->validate([
        'message' => 'required|string',
    ]);

    $case->messages()->create([
        'sender_id' => $user->id,
        'message' => $request->message,
    ]);

    return redirect()->route('reporter.chat', $case->id);
}
public function send(Request $request, $caseId)
{
    $user = auth()->user();

    $case = CaseReport::where('id', $caseId)
        ->where('reporter_id', $user->id)
        ->firstOrFail();

    $request->validate([
        'message' => 'required|string',
    ]);

    $case->messages()->create([
        'sender_id' => $user->id,
        'message' => $request->message,
    ]);

    return redirect()->route('reporter.chat', $case->id);
}
public function selectCase(Request $request)
{
    $cases = CaseReport::where('reporter_id', auth()->id())
        ->whereNull('deleted_at')
        ->get();

    $currentCase = null;
    $messages = collect();

    if ($request->filled('case_id')) {
        $currentCase = CaseReport::where('reporter_id', auth()->id())
            ->where('id', $request->case_id)
            ->firstOrFail();

        $messages = $currentCase->messages()->whereNull('deleted_at')->get();
    }

    return view('reporter.chat', compact('cases', 'currentCase', 'messages'));
}
}