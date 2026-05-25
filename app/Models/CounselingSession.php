<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'counsellor_id',
        'scheduled_at',
        'status',
        'concern',
        'concern_type',
        'intake_details',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public const STATUSES = ['pending', 'approved', 'completed', 'cancelled'];
    public const CONCERN_TYPES = ['Academic', 'Personal', 'Family', 'Career'];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function counsellor()
    {
        return $this->belongsTo(User::class, 'counsellor_id');
    }

    public function statusBadgeColor(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'approved'  => 'blue',
            'completed' => 'green',
            'cancelled' => 'red',
            default     => 'gray',
        };
    }
}
