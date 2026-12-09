<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentCodeLog extends Model
{
    protected $fillable = [
        'eligible_student_id',
        'issued_by',
        'action',
    ];

    public function eligibleStudent()
    {
        return $this->belongsTo(EligibleStudent::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }
}
