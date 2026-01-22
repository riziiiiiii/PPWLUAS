<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'category_id',
        'laboratory_id',
        'description',
        'specifications',
        'image',
        'stock',
        'max_loan_days',
        'status',
        'hourly_rate',
        'daily_rate',
        'requires_training',
        'is_active',
        'total_loans'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'requires_training' => 'boolean'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function laboratory()
    {
        return $this->belongsTo(Laboratory::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Methods
    public function isAvailable()
    {
        return $this->status === 'available' && $this->is_active;
    }

    public function getActiveLoansCount()
    {
        return $this->loans()
            ->whereIn('status', ['active', 'approved'])
            ->count();
    }

    public function incrementLoans()
    {
        $this->increment('total_loans');
    }

    public function updateStatus($status)
    {
        $this->update(['status' => $status]);
    }
}