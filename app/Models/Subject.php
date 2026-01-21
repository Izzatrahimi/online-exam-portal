<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subject extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'class_id',
    ];

    /**
     * Get the class that owns the subject.
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the exams for this subject.
     */
    public function exams()
    {
        return $this->hasMany(Exam::class, 'subject_id');
    }
}
