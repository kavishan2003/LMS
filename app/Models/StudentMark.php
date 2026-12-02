<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentMark extends Model
{
    protected $table = 'student_marks';

    protected $fillable = [
        'subject_code',
        'user_id',
        'teacher_id',
        'exam_title',
        'marks',
        'remarks',
    ];

    protected $casts = [
        'marks' => 'float',
    ];

    // Student (User) relationship
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
// A/L Subject Relationship
    public function alSubject(): BelongsTo
    {
        return $this->belongsTo(ALSubjects::class, 'subject_code', 'subject_code');
    }

    // O/L Subject Relationship
    public function olSubject(): BelongsTo
    {
        return $this->belongsTo(OLSubjects::class, 'subject_code', 'subject_code');
    }

    // Dynamic Accessor: $mark->subject 
    public function getSubjectAttribute()
    {
        return str_starts_with(strtoupper($this->subject_code), 'AL')
            ? $this->alSubject
            : $this->olSubject;
    }
}