<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sessionsAsStudent()
    {
        return $this->hasMany(CounselingSession::class, 'student_id');
    }

    public function sessionsAsCounsellor()
    {
        return $this->hasMany(CounselingSession::class, 'counsellor_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCounsellor(): bool
    {
        return $this->role === 'counsellor';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}
