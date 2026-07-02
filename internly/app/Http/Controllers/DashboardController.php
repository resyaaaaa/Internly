<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Logbook;
use App\Models\Allowance;

class DashboardController extends Controller
{
    /**
     * Supervisor dashboard
     */
    public function supervisor()
    {
        return view('dashboard.sv', [
            'totalInterns' => User::where('role', 'intern')->count(),
            'totalTasks' => Task::count(),
            'pendingLogbooks' => Logbook::where('status', 'submitted')->count(),
            'pendingAllowances' => Allowance::where('status', 'pending')->count(),
        ]);
    }

    /**
     * Intern dashboard
     */
    public function intern()
    {
        $userId = auth()->id();

        return view('dashboard.intern', [
            'totalTasks' => TaskAssignment::where('intern_id', $userId)->count(),

            'completedTasks' => TaskAssignment::where('intern_id', $userId)
                ->where('status', 'completed')
                ->count(),

            'submittedLogbooks' => Logbook::where('intern_id', $userId)->count(),

            'allowance' => Allowance::where('intern_id', $userId)
                ->latest()
                ->first(),
        ]);
    }
}
