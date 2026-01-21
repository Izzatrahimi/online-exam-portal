<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAssignment;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->class_id) {
            return view('student.dashboard', [
                'assignedExams' => collect(),
                'completedExams' => collect(),
            ])->with('warning', 'You are not assigned to any class. Please contact your lecturer.');
        }

        $assignedExamIds = ExamAssignment::where('class_id', $user->class_id)
            ->pluck('exam_id');

        $assignedExams = Exam::whereIn('id', $assignedExamIds)
            ->where('is_active', true)
            ->with(['subject', 'examAssignments' => function ($query) use ($user) {
                $query->where('class_id', $user->class_id);
            }])
            ->get()
            ->filter(function ($exam) {
                $assignment = $exam->examAssignments->first();
                if (!$assignment) return false;
                
                $now = now();
                if ($assignment->start_date && $now->lt($assignment->start_date)) {
                    return false;
                }
                if ($assignment->end_date && $now->gt($assignment->end_date)) {
                    return false;
                }
                return true;
            });

        $completedExamIds = ExamAttempt::where('student_id', $user->id)
            ->where('status', 'submitted')
            ->pluck('exam_id');

        $completedExams = Exam::whereIn('id', $completedExamIds)
            ->with(['subject'])
            ->get();

        return view('student.dashboard', compact('assignedExams', 'completedExams'));
    }
}
