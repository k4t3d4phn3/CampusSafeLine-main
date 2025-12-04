<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CaseReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = $this->getDashboardStats();

        $recent_activity = CaseReport::with(['assignedOfficer'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $casesPerMonth = CaseReport::selectRaw(
                'MONTH(incident_date) as month, CAST(COUNT(*) AS UNSIGNED) as total'
            )
            ->whereYear('incident_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $chartMonths = [];
        $chartData = [];

        for ($i = 1; $i <= 12; $i++) {
            $monthData = $casesPerMonth->firstWhere('month', $i);
            $chartMonths[] = Carbon::create()->month($i)->format('F');
            $chartData[] = $monthData ? (int) $monthData->total : 0;
        }

        $statusDistribution = CaseReport::select(
                'status',
                DB::raw('CAST(COUNT(*) AS UNSIGNED) as total')
            )
            ->groupBy('status')
            ->get();

        $statusLabels = $statusDistribution->pluck('status');
        $statusValues = $statusDistribution->pluck('total')->map(fn($v) => (int)$v);

        return view('admin.dashboard', compact(
            'stats',
            'recent_activity',
            'chartMonths',
            'chartData',
            'statusLabels',
            'statusValues'
        ));
    }

    private function getDashboardStats()
    {
        $totalReports = CaseReport::count();
        $openCases = CaseReport::whereIn('status', ['new', 'in_progress'])->count();
        $resolvedCases = CaseReport::where('status', 'resolved')->count();
        $activeOfficers = User::where('role', 'officer')->where('is_active', true)->count();
        $casesThisMonth = CaseReport::whereMonth('created_at', now()->month)->count();

        $avgResponseTimeMinutes = CaseReport::whereNotNull('responded_at')
            ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, created_at, responded_at)'));
        $avgResponseTime = $avgResponseTimeMinutes ? (int) round($avgResponseTimeMinutes / 60) : 0;

        $resolutionRate = $totalReports ? (int) round(($resolvedCases / $totalReports) * 100) : 0;

        return [
            'total_reports'      => $totalReports,
            'open_cases'         => $openCases,
            'resolved_cases'     => $resolvedCases,
            'active_officers'    => $activeOfficers,
            'cases_this_month'   => $casesThisMonth,
            'avg_response_time'  => $avgResponseTime,
            'resolution_rate'    => $resolutionRate,
        ];
    }

    public function reports()
    {
        $reports = CaseReport::orderBy('created_at', 'desc')->get();
        $officers = User::where('role', 'officer')->where('is_active', true)->get();
        return view('admin.reports', compact('reports', 'officers'));
    }

    public function assignOfficer(Request $request, CaseReport $report)
    {
        $validated = $request->validate([
            'officer_id' => ['required', 'exists:users,id'],
        ]);

        $report->assigned_officer_id = $validated['officer_id'];
        $report->save();

        return redirect()->route('admin.reports')
            ->with('success', "Officer assigned to report #{$report->case_id}");
    }

public function users(Request $request)
{
$query = User::query(); 


    // Role filter
    if ($request->filled('role')) {
        $query->where('role', $request->role);
    }
   
    if ($request->filled('is_active')) {
        $query->where('is_active', $request->is_active);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%");
        });
    }

    $users = $query->latest()->paginate(20);

    return view('admin.users', compact('users'));
}


    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:officer,admin,reporter'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:officer,admin,reporter'],
            'phone' => ['nullable', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Cannot delete your own account.']);
        }

        DB::beginTransaction();
        try {
            CaseReport::where('assigned_officer_id', $user->id)
                ->update(['assigned_officer_id' => null]);

            $user->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to delete user.']);
        }

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email'],
            'emergency_phone' => ['required', 'string', 'max:20'],
            'max_file_size' => ['required', 'integer', 'min:1', 'max:20480'],
            'allowed_file_types' => ['required', 'string'],
        ]);

        foreach ($validated as $key => $value) {
            config(["campus_safeline.{$key}" => $value]);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
public function update(Request $request)
{
    $request->validate([
        'app_name' => 'required|string|max:255',
        'contact_email' => 'required|email',
        'emergency_number' => 'nullable|string|max:20',
        'session_timeout' => 'required|integer|min:1',
        'min_password_length' => 'required|integer|min:6',
    ]);

  
    Setting::updateOrCreate(['key' => 'app_name'], ['value' => $request->app_name]);
    Setting::updateOrCreate(['key' => 'contact_email'], ['value' => $request->contact_email]);
    Setting::updateOrCreate(['key' => 'emergency_number'], ['value' => $request->emergency_number]);
    Setting::updateOrCreate(['key' => 'session_timeout'], ['value' => $request->session_timeout]);
    Setting::updateOrCreate(['key' => 'min_password_length'], ['value' => $request->min_password_length]);
    Setting::updateOrCreate(['key' => 'email_new_report'], ['value' => $request->has('email_new_report')]);
    Setting::updateOrCreate(['key' => 'email_status_update'], ['value' => $request->has('email_status_update')]);

    return redirect()->back()->with('success', 'Settings updated successfully.');
}
}
