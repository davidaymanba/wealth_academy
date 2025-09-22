<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_name',
        'customer_email',
        'amount',
        'purchased_at',
        'download_token',
        'download_count',
        'last_download'
    ];

    protected $casts = [
        'purchased_at' => 'datetime',
        'last_download' => 'datetime',
        'amount' => 'decimal:2'
    ];
}
