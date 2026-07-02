<?php

namespace App\Http\Controllers;
use App\Models\TaskProgress;

use Illuminate\Http\Request;

class TaskProgressController extends Controller
{
    public function index()
    {
        $taskprogresses = TaskProgress::with('intern')->where('supervisor_id', auth()->id())
        ->orderBy('created_at', 'desc')->paginate(10);

        return view('task-progress.index', compact('taskprogresses'));
    }

    // Create progress
    public function create()
    {
        return view('task-progress.create');
    }

    public function store (Request $request){

        $validated= $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'progress_percentage' => 'required|integer|min:0|max:100',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
            'date'=> 'required|date',
        ]);

        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('task-progress');
        }
        TaskProgress::create($validated);

        return redirect()->route('task-progress.index')->with('success', 'Progress created successfully.');

    }

    public function edit(TaskProgress $taskProgress)
    {
        return view('task-progress.edit', compact('taskProgress'));
    }

    public function update(Request $request, TaskProgress $taskprogress)
    {
         $validated= $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'progress_percentage' => 'required|integer|min:0|max:100',
            'remarks' => 'nullable|string',
            'attachment' => 'nullable|file|max:2048',
            'date'=> 'required|date',
        ]);

        $taskprogress->update($validated);
        return redirect()->route('task-progress.index')->with('success', 'Task progress updated successfully');

    }

    public function destroy(TaskProgress $taskprogress)
    {
        $taskprogress->delete();
        return redirect()->route('task-progress.index')->with('success', 'Task progress deleted successfully');

    }
}
