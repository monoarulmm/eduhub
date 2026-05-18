<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
     protected $fillable = [
        'exam_id', 'question', 'type', 'options', 'correct_answer', 'marks','time'
    ];

    protected $casts = [
        'options' => 'array', // JSON cast
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'question_id');
    }
}
