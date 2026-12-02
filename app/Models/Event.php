<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'subject_code',
        'title',
        'description',
        'event_date',
        'event_time',
        'type',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function alSubject(): BelongsTo
    {
        return $this->belongsTo(ALSubjects::class, 'subject_code', 'subject_code');
    }

    public function olSubject(): BelongsTo
    {
        return $this->belongsTo(OLSubjects::class, 'subject_code', 'subject_code');
    }

    public function getSubjectAttribute()
    {
        if (!$this->subject_code) {
            return null;
        }
        return str_starts_with(strtoupper($this->subject_code), 'AL')
            ? $this->alSubject
            : $this->olSubject;
    }
}