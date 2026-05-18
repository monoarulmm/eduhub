<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCourse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'batch_id', 'statud', 'transection_id','payment_number'
    ];

    protected $dates = ['enrolled_at'];

    // Batch relation
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

     public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
     // Course relationship
    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class, 'course_id');
    }
}
