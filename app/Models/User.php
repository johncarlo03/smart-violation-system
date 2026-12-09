<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\CustomVerifyEmail;
use App\Notifications\CustomResetPassword;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;


class User extends Authenticatable implements Auditable, MustVerifyEmail
{
    use \OwenIt\Auditing\Auditable;
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $auditExclude = ['password', 'remember_token'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
        'role',
        'id_number',
        'rfid_number',
        'course_id',
        'year_level',
        'department_id',
    ];

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn($value) => Str::title($value ?? '')
        );
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->profile_photo
            ? \Illuminate\Support\Facades\Storage::disk('supabase')->url($this->profile_photo)
            : asset('images/default-avatar.png');
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'google2fa_secret' => 'encrypted',
            'google2fa_enabled' => 'boolean',
        ];
    }

    public function violations()
    {
        // A user has many violations (foreign key is student_id)
        return $this->hasMany(Violation::class, 'student_id');
    }

    public function homeUrl(): string
    {
        return match ((int) $this->role) {
            1 => route('student.dashboard'),                    // Student
            2 => route('cso.dashboard'),                // CSO
            3 => route('sao.dashboard.index'),         // SAO
            4 => route('superadmin.users.index'),       // Super Admin
            5 => route('cso.dashboard'),
            6 => route('sao.dashboard.index'),
            7 => route('sao.dashboard.index'),
            default => route('dashboard'),
        };
    }


}
