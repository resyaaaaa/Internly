<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('intern')->where('supervisor_id', auth()->id())
        ->orderBy('created_at', 'desc')->paginate(5);
        return view ('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $interns = User::where('role', 'intern')->get();
        return view('tasks.create', compact('interns'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'intern_id' => 'required|exists:users,id',
            'title'=> 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'start_date'=> 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['supervisor_id'] = Auth::id();
        $validated['status'] = 'pending';

        Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $interns = User::where('role', 'intern')->get();
        return view ('tasks.edit', compact('task', 'interns'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'intern_id' => 'required|exists:users,id',
            'title'=> 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'start_date'=> 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:pending,ongoing,completed',
        ]);

        $task->update($validated);
        return redirect()->route('tasks.index')->with()->with('success', 'Task updated successfully');
    }


    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');    }
}
