<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouterOutage extends Model
{
    use HasFactory;
    protected $fillable = ['router_id', 'outage_started_at', 'outage_ended_at'];
    protected $casts = [
        'outage_started_at' => 'datetime',
        'outage_ended_at' => 'datetime',
    ];
}
