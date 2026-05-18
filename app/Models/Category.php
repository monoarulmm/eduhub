<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // কোন কলামগুলো mass assignable
    protected $fillable = [
        'name',
        'slug',
    ];

    // যদি চাই, slug অটো তৈরি করার জন্য accessor/mutator
    // কিন্তু সাধারণ ক্ষেত্রে controller এ Str::slug() ব্যবহার করা হয়

    public function courses()
{
    return $this->hasMany(Course::class, 'category', 'name'); 
    // Assuming 'category' in courses table stores the category name
}
}
