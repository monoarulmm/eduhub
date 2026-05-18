<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'facebook',
        'hero_title',
        'hero_description',
        'hero_img',
        'about_title',
        'about_description',
        'about_img',
        'image',
        'video',
        'name',
    ];
}
