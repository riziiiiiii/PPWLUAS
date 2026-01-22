<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function tools()
    {
        return $this->hasMany(Tool::class);
    }

    public function getActiveToolsCount()
    {
        return $this->tools()
            ->where('is_active', true)
            ->count();
    }
}