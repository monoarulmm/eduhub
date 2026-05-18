<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
        protected $fillable = [
        'name', 'title', 'description', 'image', 
        'facebook','th_id'
    ];

      protected $table = 'members'; // যদি table name 'teachers' হয়

    public function courses()
    {
        return $this->hasMany(Course::class, 'member_id', 'id');
    }

    // public function batches()
    // {
    //     return $this->hasManyThrough(
    //         Batch::class,
    //         Course::class,
    //         'member_id', // course.teacher_id
    //         'course_id',  // batch.course_id
    //         'id',         // teacher.id
    //         'id'          // course.id
    //     );
    // }

// app/Models/Member.php
// public function batches()
// {
//     return $this->belongsToMany(Batch::class, 'batch_teacher', 'teacher_id', 'batch_id');
// }

// Member.php
// 🧠 Member model এ
public function batches()
{
    return $this->belongsToMany(
        \App\Models\Batch::class,
        'batch_teacher',
        'teacher_id', // batch_teacher table er teacher_id
        'batch_id',
        'th_id',      // local key on members table (match to users.teacher_id)
        'id'          // related key on batches table
    );
}


// public function user(){ return $this->belongsTo(User::class,'teacher_id'); }
public function user()
{
    return $this->hasOne(User::class, 'teacher_id', 'th_id');
}


//  public function courses()
//     {
//         return $this->belongsToMany(Course::class, 'course_members', 'member_id', 'course_id');
//     }

 


// public function courses() {
//     return $this->hasMany(Course::class);
// }


 public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
  
}
