<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
     protected $fillable = [
        'attempt_id',
        'question_id',
        'answer',
        'images',
        'is_correct',
        'marks_awarded',
    ];

    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

 
 

    public function question()
{
    return $this->belongsTo(ExamQuestion::class, 'question_id');
}

public function result()
{
    return $this->belongsTo(ExamResult::class, 'exam_result_id');
}



}
