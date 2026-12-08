<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'attempt_no',
        'gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'amount',
        'status',
        'expires_at',
        'paid_at',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'attempt_no' => 'integer',
            'amount' => 'integer',
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
