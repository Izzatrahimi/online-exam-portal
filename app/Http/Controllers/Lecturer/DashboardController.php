<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $exams = Exam::where('lecturer_id', auth()->id())
            ->with(['subject', 'examAssignments'])
            ->latest()
            ->take(10)
            ->get();

        $totalExams = Exam::where('lecturer_id', auth()->id())->count();
        $activeExams = Exam::where('lecturer_id', auth()->id())
            ->where('is_active', true)
            ->count();

        return view('lecturer.dashboard', compact('exams', 'totalExams', 'activeExams'));
    }
}
