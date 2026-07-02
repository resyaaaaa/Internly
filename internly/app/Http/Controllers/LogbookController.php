<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LogbookController extends Controller
{
    /* =========================
        INTERN: INDEX
    ========================= */
    public function index()
    {
        $logbooks = Logbook::where('intern_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('logbooks.index', compact('logbooks'));
    }

    /* =========================
        INTERN: CREATE PAGE
    ========================= */
    public function create()
    {
        return view('logbooks.create');
    }

    /* =========================
        INTERN: SUBMIT LOGBOOK
    ========================= */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'week_number' => 'required|integer|min:1',
            'title' => 'nullable|string',
            'file_path' => 'required|file|mimes:pdf|max:5120',
            'remarks' => 'nullable|string',
        ]);

        // store file properly
        $filePath = $request->file('file_path')
            ->store('logbooks', 'public');

        Logbook::create([
            'intern_id' => Auth::id(),
            'week_number' => $validated['week_number'],
            'title' => $validated['title'] ?? null,
            'file_path' => $filePath,
            'remarks' => $validated['remarks'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('logbooks.index')
            ->with('success', 'Logbook submitted successfully');
    }

    /* =========================
        INTERN: EDIT PAGE
    ========================= */
    public function edit(Logbook $logbook)
    {
        if ($logbook->intern_id !== Auth::id()) {
            abort(403);
        }

        return view('logbooks.edit', compact('logbook'));
    }

    /* =========================
        INTERN: UPDATE LOGBOOK
    ========================= */
    public function update(Request $request, Logbook $logbook)
    {
        if ($logbook->intern_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'week_number' => 'required|integer|min:1',
            'title' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf|max:5120',
            'remarks' => 'nullable|string',
        ]);

        // replace file if uploaded
        if ($request->hasFile('file_path')) {

            if ($logbook->file_path) {
                Storage::disk('public')->delete($logbook->file_path);
            }

            $validated['file_path'] = $request->file('file_path')
                ->store('logbooks', 'public');
        }

        $logbook->update($validated);

        return redirect()
            ->route('logbooks.index')
            ->with('success', 'Logbook updated successfully');
    }

    /* =========================
        SUPERVISOR: REVIEW LOGBOOK
    ========================= */
    public function review(Request $request, Logbook $logbook)
    {
        $validated = $request->validate([
            'status' => 'required|in:submitted,reviewed,approved,rejected',
            'remarks' => 'nullable|string',
            'supervisor_file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $filePath = $logbook->supervisor_file;

        // upload reviewed file if exists
        if ($request->hasFile('supervisor_file')) {

            if ($logbook->supervisor_file) {
                Storage::disk('public')->delete($logbook->supervisor_file);
            }

            $filePath = $request->file('supervisor_file')
                ->store('logbooks/reviewed', 'public');
        }

        $logbook->update([
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
            'supervisor_file' => $filePath,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Logbook reviewed successfully');
    }

    /* =========================
        DELETE LOGBOOK
    ========================= */
    public function destroy(Logbook $logbook)
    {
        if ($logbook->intern_id !== Auth::id()) {
            abort(403);
        }

        // delete files safely
        if ($logbook->file_path) {
            Storage::disk('public')->delete($logbook->file_path);
        }

        if ($logbook->supervisor_file) {
            Storage::disk('public')->delete($logbook->supervisor_file);
        }

        $logbook->delete();

        return redirect()
            ->route('logbooks.index')
            ->with('success', 'Logbook deleted successfully');
    }
}
