<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ledger extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'payment_id',
        'entry_date',
        'description',
        'type',
        'amount',
        'category',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date',
    ];

    /**
     * Get the employee that owns the ledger entry
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the payment that owns the ledger entry
     */
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
