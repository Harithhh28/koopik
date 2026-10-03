<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_id',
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

    // -----------------------------------------------------------------
    // Relationships
    // -----------------------------------------------------------------

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    // -----------------------------------------------------------------
    // Role helpers
    // -----------------------------------------------------------------

    public function isKoopikAdmin(): bool
    {
        return in_array($this->role, ['koopik_super_admin', 'koopik_staff']);
    }

    public function isKoopikSuperAdmin(): bool
    {
        return $this->role === 'koopik_super_admin';
    }

    public function isSchoolAdmin(): bool
    {
        return in_array($this->role, ['school_admin', 'school_staff']);
    }

    public function belongsToSchool(int $schoolId): bool
    {
        return $this->school_id === $schoolId;
    }
}
