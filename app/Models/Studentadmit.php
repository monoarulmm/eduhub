<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studentadmit extends Model
{
    protected $fillable = [
        'name','f_name','m_name','image','email',
        'stu_id',
        'n_id',
        'b_id',
        'phone','g_phone','c_gpa','date','course_id','gender',
        'type','dept','batch_id','image2',
        // present_address
        'present_village','present_post','present_post_code','present_upazila','present_district','present_division',
        // permanent_address
        'permanent_village','permanent_post','permanent_post_code','permanent_upazila','permanent_district','permanent_division',
    ];
   

    // StudentAdmit.php
public function batch()
{
    return $this->belongsTo(\App\Models\Batch::class, 'batch_id', 'id');
}



// public function course()
// {
//     return $this->belongsTo(Course::class, 'course_id');
// }

// App\Models\Student.php

 // Payments relation
    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class, 'student_id', 'id');
    }
// public function user()
// {
//     return $this->hasOne(User::class, 'student_id', 'stu_id');
// }

 public function students()
    {
        return $this->hasMany(Studentadmit::class, 'batch_id');
    }





// App\Models\Studentadmit.php
public function course()
{
    return $this->belongsTo(\App\Models\Course::class, 'course_id', 'id');
}


// App\Models\Studentadmit.php
public function batches()
{
    return $this->belongsToMany(Batch::class, 'batch_student', 'student_id', 'batch_id')
                ->withTimestamps();
}


public function results(){ return $this->hasMany(ExamResult::class,'student_id'); }
public function attempts(){ return $this->hasMany(ExamAttempt::class,'student_id'); }
public function attendances(){ return $this->hasMany(Attendance::class,'student_id'); }




// public function user(){ return $this->belongsTo(User::class,'student_id'); }
// In Studentadmit model
public function examResults()
{
    return $this->hasMany(\App\Models\ExamAttempt::class, 'student_id');
}


    public function user()
    {
        // studentadmits.student_id → users.id
        return $this->belongsTo(User::class, 'stu_id', 'student_id');
    }

}

