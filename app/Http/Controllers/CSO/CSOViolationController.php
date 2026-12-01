<?php

namespace App\Http\Controllers;

use App\Models\User;
use \App\Models\Violation;
use Illuminate\Http\Request;

class CSOViolationController extends Controller
{
    public function index()
    {
        // 1. Get totals for the Stat Cards
        $totalViolations = Violation::count();
        $pendingReview = Violation::where('status', 'pending')->count();
        $majorIncidents = Violation::whereHas('offense', function ($query) {
            $query->whereIn('category', ['Serious', 'Very Serious']);
        })->whereDate('created_at', today()) ->count();

        // 2. Get the main queue with Relationships (Eager Loading)
        $violations = Violation::with(['student', 'cso', 'department', 'offense'])
            ->latest()
            ->whereDate('created_at', today())
            ->paginate(10);
            

        return view('violations', compact('totalViolations', 'pendingReview', 'majorIncidents', 'violations'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'offense_id' => 'required|exists:offenses,id',
            'description' => 'required|string',
            'evidence_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 1. Get the Student to find their Department ID
        $student = User::findOrFail($request->student_id);

        // 2. Handle the Image Upload
        $imagePath = null;
        if ($request->hasFile('evidence_image')) {
            $imagePath = $request->file('evidence_image')->store('evidence', 'public');
        }

        // 3. Save the Violation
        Violation::create([
            'student_id' => $student->id,
            'cso_id' => auth()->id(),
            'department_id' => $student->department_id,
            'offense_id' => $request->offense_id,
            'description' => $request->description,
            'evidence_image' => $imagePath,
        ]);

        return back()->with('status', 'Violation has been recorded successfully.');
    }
}
