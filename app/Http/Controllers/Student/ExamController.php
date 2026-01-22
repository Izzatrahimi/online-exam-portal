<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAnswer;
use App\Models\ExamAttempt;
use App\Models\ExamAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function show(Exam $exam)
    {
        $user = auth()->user();

        if (!$user->class_id) {
            abort(403, 'You are not assigned to any class.');
        }

        $assignment = ExamAssignment::where('exam_id', $exam->id)
            ->where('class_id', $user->class_id)
            ->first();

        if (!$assignment) {
            abort(403, 'This exam is not assigned to your class.');
        }

        $now = now();
        if ($assignment->start_date && $now->lt($assignment->start_date)) {
            abort(403, 'This exam has not started yet.');
        }
        if ($assignment->end_date && $now->gt($assignment->end_date)) {
            abort(403, 'This exam has ended.');
        }

        // Check if student has exceeded max attempts
        $submittedAttempts = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('status', 'submitted')
            ->count();

        if ($submittedAttempts >= $exam->max_attempts) {
            return redirect()->route('student.dashboard')
                ->with('error', "You have reached the maximum number of attempts ({$exam->max_attempts}) for this exam.");
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('status', '!=', 'submitted')
            ->first();

        if (!$attempt) {
            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'student_id' => $user->id,
                'started_at' => now(),
                'status' => 'in_progress',
            ]);
        }

        $exam->load(['questions' => function ($query) {
            $query->orderBy('order');
        }]);

        $answers = ExamAnswer::where('exam_attempt_id', $attempt->id)
            ->pluck('answer_text', 'question_id')
            ->toArray();

        $timeRemaining = ($exam->time_limit * 60) - $attempt->started_at->diffInSeconds(now());

        return view('student.exams.take', compact('exam', 'attempt', 'answers', 'timeRemaining'));
    }

    public function submitAnswer(Request $request, Exam $exam)
    {
        $user = auth()->user();

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('status', '!=', 'submitted')
            ->firstOrFail();

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'string'],
        ]);

        foreach ($validated['answers'] as $questionId => $answerText) {
            ExamAnswer::updateOrCreate(
                [
                    'exam_attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                ],
                [
                    'answer_text' => $answerText,
                ]
            );
        }

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, Exam $exam)
    {
        $user = auth()->user();

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('status', '!=', 'submitted')
            ->firstOrFail();

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();

        try {
            $exam->load('questions');
            $totalMarks = 0;
            $score = 0;

            foreach ($exam->questions as $question) {
                $answerText = $validated['answers'][$question->id] ?? null;
                $totalMarks += $question->marks;

                $isCorrect = false;
                $marksObtained = 0;

                // Check if answer matches correct answer (case-insensitive for text answers)
                if ($answerText !== null && $question->correct_answer !== null) {
                    $answerMatch = $question->question_type === 'multiple_choice' 
                        ? $answerText === $question->correct_answer
                        : strtolower(trim($answerText)) === strtolower(trim($question->correct_answer));
                    
                    if ($answerMatch) {
                        $isCorrect = true;
                        $marksObtained = $question->marks;
                        $score += $question->marks;
                    }
                }

                ExamAnswer::updateOrCreate(
                    [
                        'exam_attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'answer_text' => $answerText,
                        'is_correct' => $isCorrect,
                        'marks_obtained' => $marksObtained,
                    ]
                );
            }

            $timeSpent = $attempt->started_at->diffInSeconds(now());

            $attempt->update([
                'submitted_at' => now(),
                'time_spent' => $timeSpent,
                'score' => $score,
                'total_marks' => $totalMarks,
                'status' => 'submitted',
            ]);

            DB::commit();

            return redirect()->route('student.exams.result', ['exam' => $exam, 'attempt_id' => $attempt->id])
                ->with('success', 'Exam submitted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to submit exam. Please try again.');
        }
    }

    public function result(Exam $exam, Request $request)
    {
        $user = auth()->user();

        // If attempt_id is provided (from recent submission), show that specific attempt
        // Otherwise, show the best attempt (from dashboard)
        if ($request->has('attempt_id')) {
            $attempt = ExamAttempt::where('id', $request->attempt_id)
                ->where('exam_id', $exam->id)
                ->where('student_id', $user->id)
                ->where('status', 'submitted')
                ->firstOrFail();
        } else {
            $attempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('student_id', $user->id)
                ->where('status', 'submitted')
                ->orderBy('score', 'desc')
                ->firstOrFail();
        }

        $exam->load(['questions' => function ($query) {
            $query->orderBy('order');
        }]);

        $answers = ExamAnswer::where('exam_attempt_id', $attempt->id)
            ->with('question')
            ->get()
            ->keyBy('question_id');

        return view('student.exams.result', compact('exam', 'attempt', 'answers'));
    }
}
