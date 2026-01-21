<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassModel extends BaseModel
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the students in this class.
     */
    public function students()
    {
        return $this->hasMany(User::class, 'class_id');
    }

    /**
     * Get the subjects for this class.
     */
    public function subjects()
    {
        return $this->hasMany(Subject::class, 'class_id');
    }

    /**
     * Get the exam assignments for this class.
     */
    public function examAssignments()
    {
        return $this->hasMany(ExamAssignment::class, 'class_id');
    }
}
