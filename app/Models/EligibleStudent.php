<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Department;
use App\Models\Course;

class EligibleStudent extends Model
{
    protected $fillable = [
        'student_id',
        'full_name',
        'department_id',
        'course_id',
        'year_level',
        'claim_code_hash',
        'claim_code_expires_at',
        'claimed_at',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'claim_code_expires_at' => 'datetime',
            'claimed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function logs()
    {
        return $this->hasMany(EnrollmentCodeLog::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
