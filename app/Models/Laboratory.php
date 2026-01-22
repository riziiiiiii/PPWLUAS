<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'location',
        'user_id',
        'description',
        'contact_person',
        'contact_phone',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tools()
    {
        return $this->hasMany(Tool::class);
    }

    public function getAvailableToolsCount()
    {
        return $this->tools()
            ->where('is_active', true)
            ->where('status', 'available')
            ->count();
    }

    public function getTotalToolsCount()
    {
        return $this->tools()
            ->where('is_active', true)
            ->count();
    }
}