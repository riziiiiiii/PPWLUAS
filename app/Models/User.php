<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'faculty',
        'student_id',
        'password', 
        'role',
        'phone',
        'address',
        'reputation_score',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function laboratory()
    {
        return $this->hasOne(Laboratory::class);
    }

    // Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isLabStaff()
    {
        return $this->role === 'lab_staff';
    }

    public function getActiveLoansCount()
    {
        return $this->loans()
            ->whereIn('status', ['active', 'approved'])
            ->count();
    }

    public function getPendingLoansCount()
    {
        return $this->loans()
            ->where('status', 'pending')
            ->count();
    }
}