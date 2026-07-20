<?php

namespace App\Http\Controllers;

use App\Models\Allowance;
use App\Models\User;
use Illuminate\Http\Request;

class AllowanceController extends Controller
{
    // Index
    public function index()
    {
        $allowances = Allowance::where('supervisor_id', auth()->id())
        ->orderBy('month', 'desc')
        ->paginate(5);
        return view('allowances.index', compact('allowances'));
    }

    // Create
    public function create()
    {
        $interns = User::where('role', 'intern')->orderBy('name')->get();
        return view('allowances.create', compact('interns'));
    }

    // Store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'intern_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'month' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'status' => 'required|in:pending,paid',
            'remarks' => 'nullable|string|max:255',
        ]);
        $validated['supervisor_id'] = auth()->id();

        Allowance::create($validated);
        return redirect()->route('allowances.index')->with('success', 'Allowance record created successfully');
    }

    // Edit
    public function edit(Allowance $allowance)
    {
        if ($allowance->supervisor_id !== auth()->id()){
            abort(403);
        }

        $interns = User::where('role', 'intern')->orderBy('name')->get();
        return view('allowances.edit', compact('allowance','interns'));
    }

    // Update
    public function update(Request $request, Allowance $allowance)
    {
        if ($allowance->supervisor_id !== auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'intern_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'month' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'status' => 'required|in:pending,paid',
            'remarks' => 'nullable|string|max:255',
        ]);

        $allowance->update($validated);
        return redirect()->route('allowances.index')->with('success', 'Allowance updated successfully');
    }

    // Destroy
    public function destroy(Allowance $allowance)
    {
        if ($allowance->supervisor_id !== auth()->id()) {
            abort(403);
        }

        $allowance->delete();
        return redirect()->route('allowances.index')->with('success', 'Allowance deleted successfully');
    }

}
