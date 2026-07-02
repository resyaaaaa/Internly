<?php

namespace App\Http\Controllers;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // Create feedback
    public function create()
    {
        return view('feedbacks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'comment' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);
        $validated[supervisor_id] = auth()->id();

        Feedback::create($validated);

        return redirect()->route('task-progress.index')->with('success', 'Feedback submitted successfully');
    }

    public function edit(Feedback $feedback)
    {
        if ($feedback->supervisor_id !== auth()->id()) {
            abort(403);
        }
        $interns = User::where('role', 'intern')->get();
        return view('feedbacks.edit', compact('feedback','interns'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        if($feedback->supervisor_id !== auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'comment' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',

        ]);

        $feedback->update($validated);
        return redirect()->route('task-progress.index')->with('success', 'Feedback updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();
        return redirect()->route('task-progress.index')->with('success', 'Feedback deleted successfully');
    }


}
