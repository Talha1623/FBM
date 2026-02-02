<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'cnic',
        'position',
        'sections',
        'salary',
        'daily_rate',
        'address',
        'hire_date',
        'status',
        'shift',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'hire_date' => 'date',
    ];

    /**
     * Get the payments for the employee
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
