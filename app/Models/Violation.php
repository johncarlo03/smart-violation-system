<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OffensePenalty;
use App\Models\Appeal;
use App\Models\Course;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;


class Violation extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = [
        'student_id',
        'offense_id',
        'cso_id',
        'department_id',
        'penalty_id',
        'description',
        'evidence_image',
        'status',
        'resolution_notes',
        'resolved_at',
        'resolved_by',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];
    public function incidents()
    {
        return $this->belongsTo(Offense::class);
    }

    public function offense()
    {
        return $this->belongsTo(Offense::class);
    }

    public function penalty()
    {
        return $this->belongsTo(OffensePenalty::class, 'penalty_id');
    }
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            User::class,
            'id',         // users.id
            'id',         // courses.id
            'student_id', // violations.student_id
            'course_id'   // users.course_id
        );
    }

    // 2. The Officer who reported it
    public function cso()
    {
        return $this->belongsTo(User::class, 'cso_id');
    }

    // 3. The Department it belongs to
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function appeals()
    {
        return $this->hasMany(Appeal::class);
    }

    protected static function booted(): void
    {
        static::creating(function ($violation) {
            $violation->uuid ??= (string) Str::uuid();
        });
    }

    public function getEvidenceImageUrlAttribute(): ?string
    {
        return $this->evidence_image
            ? \Illuminate\Support\Facades\Storage::disk('supabase')->url($this->evidence_image)
            : null;
    }

    public function appeal(): HasOne
    {
        return $this->hasOne(Appeal::class, 'violation_id');
    }
}
