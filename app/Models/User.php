<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\CustomResetPassword;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name',
    'email',
    'phone',
    'gender',
    'role',
    'dob',
    'address',
    'nic',
    'profile_photo_path',
    'password', ])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function olsubjects()
    {
        return $this->hasOne(StudentOlSubject::class, 'user_id');
    }

    public function alsubjects()
    {
        return $this->hasOne(StudentAlSubject::class, 'user_id');
    }

    public function getGradeLabelAttribute()
    {
        if ($this->alsubjects) {
            return "Grade {$this->alsubjects->grade} A/L";
        }

        if ($this->olsubjects) {
            $grade = $this->olsubjects->grade;
            $tag = in_array($grade, [10, 11]) ? ' O/L' : '';

            return "Grade {$grade}{$tag}";
        }

        return null;
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function teacherSubject()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    /**
     * Send the custom password reset notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new CustomResetPassword($token));
    }
}
