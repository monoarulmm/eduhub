<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'student_id','fee_type','amount','year','month','week','paid_at','payment_method','batch','course',
         'guest_name',
    'admit_code',
    ];

    protected $casts = [
    'paid_at' => 'datetime',
];

    public function student()
    {
        return $this->belongsTo(\App\Models\Studentadmit::class,'student_id');
    }
}
