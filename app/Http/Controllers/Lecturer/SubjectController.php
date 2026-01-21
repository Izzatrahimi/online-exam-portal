<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('class')->latest()->get();
        return view('lecturer.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('lecturer.subjects.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        Subject::create($validated);

        return redirect()->route('lecturer.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $classes = ClassModel::all();
        return view('lecturer.subjects.edit', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'class_id' => ['required', 'exists:classes,id'],
        ]);

        $subject->update($validated);

        return redirect()->route('lecturer.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('lecturer.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}
