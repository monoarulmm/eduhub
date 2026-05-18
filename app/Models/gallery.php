<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class gallery extends Model
{
    protected $fillable = ['image','course_id']; // শুধু image
    // App\Models\Gallery.php

public function course()
{
    return $this->belongsTo(\App\Models\Course::class, 'course_id');
}

// Gallery.php
// public function course()
// {
//     return $this->belongsTo(Course::class);
// }

}
