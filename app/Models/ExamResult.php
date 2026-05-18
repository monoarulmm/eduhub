<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'result_code',
        'student_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'marks',
        'grade',
    ];



    // ✅ Get Course via Exam (Fallback course name)
    public function getCourseNameAttribute()
    {
        return $this->exam->course->name ?? '-';
    }

    // ✅ Get Total Marks from Exam
    public function getTotalMarksAttribute()
    {
        return $this->exam->total_marks ?? '-';
    }

    // ✅ Get Exam Date formatted
    public function getExamDateAttribute()
    {
        return $this->exam && $this->exam->date
            ? \Carbon\Carbon::parse($this->exam->date)->format('d M Y')
            : '-';
    }












    // public function answers() { return $this->hasMany(ExamAnswer::class); }


    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'exam_result_id')->with('question'); // 🔹 eager load question
    }

    public function student()
    {
        return $this->belongsTo(Studentadmit::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
