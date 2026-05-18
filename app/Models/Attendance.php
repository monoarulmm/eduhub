<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
      protected $fillable = ['student_id', 'batch_id', 'date', 'status'];

    public function student()
    {
        return $this->belongsTo(Studentadmit::class, 'student_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function course()
{
    return $this->belongsTo(Course::class, 'course_id');
}




public function teacher()
{
    return $this->belongsTo(\App\Models\Member::class);
}

}
