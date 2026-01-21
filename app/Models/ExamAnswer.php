<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamAnswer extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'exam_attempt_id',
        'question_id',
        'answer_text',
        'is_correct',
        'marks_obtained',
    ];

    /**
     * Get the exam attempt.
     */
    public function examAttempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    /**
     * Get the question.
     */
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
