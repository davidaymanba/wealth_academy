<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'subscribed_at',
        'download_token',
        'download_count',
        'last_download'
    ];

    protected $casts = [
        'subscribed_at' => 'datetime',
        'last_download' => 'datetime'
    ];
}
