<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestExam extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'dept',
        'exam_ids',
        'total_fee',
        'status',
        'transaction_id',
        'payment_number',
        'admit_code',

        'mcq',
        'written',
        'result',
        'subject'
    ];


    protected $casts = [
        'exam_ids' => 'array',
        'marks'    => 'array',

    ];
}
