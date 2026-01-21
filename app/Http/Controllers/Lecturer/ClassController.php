<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::withCount('students')->with('students')->latest()->get();
        return view('lecturer.classes.index', compact('classes'));
    }

    public function create()
    {
        $allStudents = \App\Models\User::where('role', 'student')->get();
        return view('lecturer.classes.create', compact('allStudents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        $class = ClassModel::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        $studentIds = $validated['students'] ?? [];
        \App\Models\User::whereIn('id', $studentIds)->update(['class_id' => $class->id]);

        return redirect()->route('lecturer.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function edit(ClassModel $class)
    {
        $class->load('students');
        $allStudents = \App\Models\User::where('role', 'student')->get();
        return view('lecturer.classes.edit', compact('class', 'allStudents'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        // Update class details
        $class->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        // Update student assignments: only detach students currently in this class
        // that are not selected, and attach the selected ones.
        $studentIds = $validated['students'] ?? [];

        // Remove students from this class if they were not selected
        \App\Models\User::where('role', 'student')
            ->where('class_id', $class->id)
            ->whereNotIn('id', $studentIds)
            ->update(['class_id' => null]);

        // Assign selected students to this class
        if (!empty($studentIds)) {
            \App\Models\User::whereIn('id', $studentIds)
                ->update(['class_id' => $class->id]);
        }

        return redirect()->route('lecturer.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();

        return redirect()->route('lecturer.classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
