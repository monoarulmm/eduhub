<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{

    // কোন কলামগুলো mass assignable
    protected $fillable = [
    
        'slug',
        'name',
        // Optional unique code for batch
        'course_id',
        'start_date',
        'end_date',
        'description',
        'type'
    ];
// jokhn course onujai batch er relation korte use rkora hoise


   public function student()
{
    return $this->hasMany(Studentadmit::class, 'batch', 'name'); 
    // Assuming 'category' in courses table stores the category name
}




public function product()
{
    return $this->belongsTo(Product::class);
}

// public function students()
//     {
//         return $this->belongsToMany(User::class, 'batch_student', 'batch_id', 'student_id')
//                     ->withPivot('start_time', 'end_time')
//                     ->withTimestamps();
//     }

    public function enrolledCount()
    {
        return $this->students()->count();
    }





  public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function students()
    {
        return $this->hasMany(Studentadmit::class, 'batch_id', 'id');
    }






    //     public function teachers()
    // {
    //     return $this->belongsToMany(\App\Models\User::class, 'batch_teacher', 'batch_id', 'teacher_id')->withTimestamps();
    // }




public function teachers()
{
    return $this->belongsToMany(
        User::class,
        'batch_teacher',
        'batch_id',    // current model foreign key in pivot
        'teacher_id',  // related model key in pivot
        'id',          // local key in batches
        'teacher_id'   // users table এর column যেটা foreign হবে
    );
}


public function exams()
{
    return $this->belongsToMany(\App\Models\Exam::class, 'batch_exam', 'batch_id', 'exam_id');
}


    
}
