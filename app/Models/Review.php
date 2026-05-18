<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['student_id', 'course_id', 'rating', 'comment', 'status'];




    // public function course() {
    //     return $this->belongsTo(Course::class);
    // }

    // Scope for approved reviews only
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }



    // Or, if reviews.stu_id points to studentadmits.stu_id
    //    public function studentAdmit()
    //     {
    //         return $this->belongsTo(StudentAdmit::class, 'student_id', 'id'); // make sure foreign keys match
    //     }

    // If review is linked directly to a user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // If review is linked to a student admit
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function studentadmit()
    {
        // এখানে 'user_id' হচ্ছে reviews টেবিলের foreign key
        // আর 'id' হচ্ছে studentadmits টেবিলের primary key
        return $this->belongsTo(Studentadmit::class, 'user_id', 'stu_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
