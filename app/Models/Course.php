<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{

       protected $fillable = [
        'name', 
        'image',
        'description',

   
        'category',
        
        'member_id',
        

        'price',
        'offer_price',
        'lesson',
        'length',
        'class',
        'practice_sheet',
        
        
    ];


    //  public function sections()
    // {
    //     return $this->hasMany(Section::class);
    // }




    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }


//     public function member()
// {
//     return $this->belongsTo(Member::class);
// }

// public function student() {
//     return $this->belongsTo(Studentadmit::class);
// }

   public function student()
{
    return $this->hasMany(Studentadmit::class, 'course_id', 'id'); 
    // Assuming 'category' in courses table stores the category name
}


// public function students()
// {
//     return $this->belongsToMany(
//         Studentadmit::class,
//         'batch_students',
//         'batch_id',
//         'student_id'
//     );
// }
// App\Models\Course.php
public function students()
{
    return $this->hasMany(\App\Models\Studentadmit::class, 'course_id', 'id');
}


    public function teachers()
    {
        return $this->belongsToMany(Member::class, 'course_members', 'course_id', 'member_id');
    }



     public function teacher()
    {
        return $this->belongsTo(Member::class, 'member_id', 'id');
    }

    public function batches()
    {
        return $this->hasMany(Batch::class, 'course_id', 'id');
    }

    // Course.php
public function galleries()
{
    return $this->hasMany(gallery::class);
}


// studentreview table course ase but ei course_id nie kaj kore
public function studentreviews()
{
    return $this->hasMany(studentreview::class, 'course');
}


    public function reviews()
    {
        return $this->hasMany(Review::class, 'course_id');
    }

      public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }


    
}

