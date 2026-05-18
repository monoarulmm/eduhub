<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exam extends Model
{

    use HasFactory;
    protected $casts = [
        'online' => 'boolean',
        'exam_date' => 'date',
        'fee' => 'decimal:2',
        'batch_ids' => 'array',
    ];


    protected $fillable = [
        'title',
        'type',
        'total_marks',
        'exam_date',
        'online',
        'instructions',
        'fee',
        'batch_ids',
        'teacher_id'
    ];



    public function batches()
    {
        return \App\Models\Batch::whereIn('id', $this->batch_ids ?? [])->get();
    }
    // Exam.php
    public function getBatchesAttribute()
    {
        $batchIds = json_decode($this->batch_ids ?? '[]', true);
        return \App\Models\Batch::whereIn('id', $batchIds)->get();
    }

    // public function course(){ return $this->belongsTo(Course::class); }
    // public function batch(){ return $this->belongsTo(Batch::class); }
    public function results()
    {
        return $this->hasMany(ExamResult::class, 'exam_id');
    }

    // Relation: Exam belongs to a course


    // Relation: Exam belongs to a batch (optional)


    // Relation: Exam has many questions
    public function questions()
    {
        return $this->hasMany(ExamQuestion::class);
    }

    // Relation: Exam has many attempts
    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    // Relation: Exam has many results



    public function teacher()
    {
        return $this->belongsTo(\App\Models\Member::class, 'teacher_id');
    }

    // App\Models\Exam.php
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
