<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exam extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'subject_id',
        'lecturer_id',
        'time_limit',
        'total_marks',
        'is_active',
        'max_attempts',
    ];

    /**
     * Get the subject that owns the exam.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * Get the lecturer who created the exam.
     */
    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    /**
     * Get the questions for this exam.
     */
    public function questions()
    {
        return $this->hasMany(Question::class, 'exam_id')->orderBy('order');
    }

    /**
     * Get the exam assignments.
     */
    public function examAssignments()
    {
        return $this->hasMany(ExamAssignment::class, 'exam_id');
    }

    /**
     * Get the exam attempts.
     */
    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }
}
