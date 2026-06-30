<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['transaction_id', 'merchant_order_id', 'amount', 'status', 'raw_response'];
    protected $casts = ['raw_response' => 'array'];
}
