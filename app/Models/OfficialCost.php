<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OfficialCost extends Model
{
     use HasFactory;

    protected $table = 'official_costs';

    protected $fillable = [
        'title',
        'fee_type',
        'fee_desc',
        'amount',
        'month',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];
}

