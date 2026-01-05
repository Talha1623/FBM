<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'employee_id',
        'amount',
        'payment_date',
        'payment_method',
        'description',
        'status',
        'reference_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    /**
     * Get the employee that owns the payment
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
