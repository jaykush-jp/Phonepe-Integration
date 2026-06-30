<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_order_id',
        'phonepe_order_id',
        'customer_name',
        'customer_email',
        'customer_mobile',
        'amount',
        'amount_paise',
        'status',
        'phonepe_response',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'amount_paise' => 'integer',
    ];

    // Convenience accessors
    public function isCompleted(): bool  { return $this->status === 'COMPLETED'; }
    public function isPending(): bool    { return $this->status === 'PENDING'; }
    public function isFailed(): bool     { return in_array($this->status, ['FAILED', 'ERROR']); }
}
