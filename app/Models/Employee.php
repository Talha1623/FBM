<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'cnic',
        'position',
        'salary',
        'address',
        'hire_date',
        'status',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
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
