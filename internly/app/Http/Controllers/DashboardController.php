<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Logbook;
use App\Models\Allowance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Supervisor dashboard
     */
    public function supervisor()
    {
        // If supervisor metrics should be filtered by the logged-in supervisor:
        // $supervisorId = auth()->id();

        $interns = User::where('role', 'intern')->with(['profile', 'tasks', 'logbooks'])->paginate(5);

        return view('dashboard.sv', [
            'totalInterns' => User::where('role', 'intern')->count(),
            'totalTasks' => Task::count(),
            'pendingLogbooks' => Logbook::where('status', 'submitted')->count(),
            'pendingAllowances' => Allowance::where('status', 'pending')->count(),
            'interns' => $interns, // Pass interns to the view
        ]);
    }

    /**
     * Intern dashboard
     */
    public function intern()
    {
        $userId = auth()->id();

        return view('dashboard.intern', [
            'user' => auth()->user(),

            'totalTasks' => Task::where('intern_id', $userId)->count(),

            'completedTasks' => Task::where('intern_id', $userId)
                ->where('status', 'completed')
                ->count(),

            'tasks' => Task::where('intern_id', $userId)
                ->latest()
                ->paginate(10),

            'monthlyAllowance' => Allowance::where('intern_id', $userId)
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, SUM(amount) as total')
                ->groupByRaw('YEAR(created_at), MONTH(created_at)')
                ->orderByRaw('YEAR(created_at) DESC, MONTH(created_at) DESC')
                ->get(),

            'allowanceNotice' => Allowance::where('intern_id', $userId)
                ->where('status', 'pending')
                ->count(),

            'reviewedLogbooks' => Logbook::where('intern_id', $userId)
                ->where('status', 'reviewed')
                ->count(),
        ]);
    }
}
