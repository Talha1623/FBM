<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'employee_id',
        'product_id',
        'quantity',
        'products_json',
        'payment_type',
        'days_worked',
        'daily_rate',
        'from_date',
        'to_date',
        'amount',
        'payment_date',
        'payment_method',
        'description',
        'status',
        'reference_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'quantity' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'products_json' => 'array',
        'payment_date' => 'date',
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    /**
     * Get the products_json attribute, ensuring it's always an array
     * Laravel's 'array' cast handles JSON automatically, but this ensures safety
     */
    public function getProductsJsonAttribute($value)
    {
        // Laravel's array cast processes first, so $value should already be an array
        // But we add safety checks in case cast fails
        if (is_array($value)) {
            return $value;
        }
        
        if (is_null($value) || $value === '') {
            return [];
        }
        
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Get the employee that owns the payment
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the product for this payment
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
