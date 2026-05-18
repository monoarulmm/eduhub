<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{

    // app/Models/ExamAttempt.php
protected $casts = [
    'started_at' => 'datetime',
    'finished_at' => 'datetime',
];


    protected $fillable = [
        'exam_id',
        'student_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'guest_dept',
        'started_at',
        'finished_at',
        'marks_obtained',
        'graded',
        'payment_number',
        'transaction_id',
        'attempt_code',
        'payment_status',
 
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Studentadmit::class, 'student_id', 'id');
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }

    public function scopeByGuest($query, $email, $phone)
{
    return $query->where('guest_email', $email)
                 ->orWhere('guest_phone', $phone);
}
}
