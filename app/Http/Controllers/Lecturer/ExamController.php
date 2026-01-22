<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Exam;
use App\Models\ExamAssignment;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::where('lecturer_id', auth()->id())
            ->with(['subject', 'examAssignments.class'])
            ->latest()
            ->get();

        return view('lecturer.exams.index', compact('exams'));
    }

    public function create()
    {
        $subjects = Subject::with('class')->get();
        return view('lecturer.exams.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'time_limit' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.question_text' => ['required', 'string'],
            'questions.*.question_type' => ['required', 'in:multiple_choice,open_text'],
            'questions.*.marks' => ['required', 'integer', 'min:1'],
            'questions.*.options' => ['nullable'],
            'questions.*.options_text' => ['nullable', 'string'],
            'questions.*.correct_answer' => ['nullable', 'string'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['exists:classes,id'],
        ]);

        $totalMarks = collect($validated['questions'])->sum('marks');

        $exam = Exam::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'subject_id' => $validated['subject_id'],
            'lecturer_id' => auth()->id(),
            'time_limit' => $validated['time_limit'],
            'total_marks' => $totalMarks,
            'max_attempts' => $validated['max_attempts'],
        ]);

        foreach ($validated['questions'] as $index => $questionData) {
            $options = null;
            if ($questionData['question_type'] === 'multiple_choice') {
                if (isset($questionData['options']) && is_array($questionData['options'])) {
                    // New format: array of options from input fields
                    $options = array_filter(array_map('trim', $questionData['options']));
                }
            }

            Question::create([
                'exam_id' => $exam->id,
                'question_text' => $questionData['question_text'],
                'question_type' => $questionData['question_type'],
                'options' => $options,
                'correct_answer' => $questionData['correct_answer'] ?? null,
                'marks' => $questionData['marks'],
                'order' => $index + 1,
            ]);
        }

        if (isset($validated['classes'])) {
            foreach ($validated['classes'] as $classId) {
                ExamAssignment::create([
                    'exam_id' => $exam->id,
                    'class_id' => $classId,
                ]);
            }
        }

        return redirect()->route('lecturer.exams.index')
            ->with('success', 'Exam created successfully.');
    }

    public function show(Exam $exam)
    {
        $exam->load(['questions', 'subject', 'examAssignments.class']);
        return view('lecturer.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        if ($exam->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $subjects = Subject::with('class')->get();
        $classes = ClassModel::all();
        $exam->load(['questions', 'examAssignments']);

        return view('lecturer.exams.edit', compact('exam', 'subjects', 'classes'));
    }

    public function update(Request $request, Exam $exam)
    {
        if ($exam->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'time_limit' => ['required', 'integer', 'min:1'],
            'max_attempts' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['exists:classes,id'],
            'questions' => ['nullable', 'array'],
            'questions.*.question_text' => ['nullable', 'string'],
            'questions.*.question_type' => ['nullable', 'in:multiple_choice,open_text'],
            'questions.*.marks' => ['nullable', 'integer', 'min:1'],
            'questions.*.options' => ['nullable', 'array'],
            'questions.*.correct_answer' => ['nullable', 'string'],
        ]);

        // Handle checkbox - if not present in request, set to 0
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        $exam->update($validated);

        // Update class assignments
        ExamAssignment::where('exam_id', $exam->id)->delete();
        if (isset($validated['classes'])) {
            foreach ($validated['classes'] as $classId) {
                ExamAssignment::create([
                    'exam_id' => $exam->id,
                    'class_id' => $classId,
                ]);
            }
        }

        // Update questions if provided
        if (isset($validated['questions'])) {
            $existingQuestionIds = $exam->questions->pluck('id')->toArray();
            $submittedQuestionIds = [];

            foreach ($validated['questions'] as $questionId => $questionData) {
                // Check if it's a numeric ID (existing question)
                if (is_numeric($questionId) && in_array($questionId, $existingQuestionIds)) {
                    $submittedQuestionIds[] = $questionId;
                    
                    $question = Question::find($questionId);
                    if ($question) {
                        $options = null;
                        if ($questionData['question_type'] === 'multiple_choice') {
                            if (isset($questionData['options']) && is_array($questionData['options'])) {
                                $options = array_filter(array_map('trim', $questionData['options']));
                            }
                        }

                        $question->update([
                            'question_text' => $questionData['question_text'],
                            'question_type' => $questionData['question_type'],
                            'options' => $options,
                            'correct_answer' => $questionData['correct_answer'] ?? null,
                            'marks' => $questionData['marks'],
                        ]);
                    }
                }
            }

            // Delete questions that were removed
            Question::where('exam_id', $exam->id)
                ->whereNotIn('id', $submittedQuestionIds)
                ->delete();
        }

        return redirect()->route('lecturer.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    public function assignClasses(Request $request, Exam $exam)
    {
        if ($exam->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'classes' => ['required', 'array'],
            'classes.*' => ['exists:classes,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
        ]);

        ExamAssignment::where('exam_id', $exam->id)->delete();

        foreach ($validated['classes'] as $classId) {
            ExamAssignment::create([
                'exam_id' => $exam->id,
                'class_id' => $classId,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
            ]);
        }

        return redirect()->route('lecturer.exams.index')
            ->with('success', 'Exam assigned to classes successfully.');
    }

    public function destroy(Exam $exam)
    {
        if ($exam->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $exam->delete();

        return redirect()->route('lecturer.exams.index')
            ->with('success', 'Exam deleted successfully.');
    }
}
