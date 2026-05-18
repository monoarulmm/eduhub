<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',        // ✅ নতুন ফিল্ড
        'student_id',  // ✅ নতুন ফিল্ড
        'teacher_id',  // ✅ নতুন ফিল্ড
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


// public function batches()
//     {
//         return $this->belongsToMany(Batch::class, 'batch_student', 'student_id', 'batch_id')
//                     ->withPivot('start_time', 'end_time')
//                     ->withTimestamps();
//     }


   


public function isAdmin(){ return $this->role === 'admin'; }
public function isTeacher(){ return $this->role === 'teacher'; }
public function isStudent(){ return $this->role === 'student'; }


// public function studentProfile(){ return $this->hasOne(Studentadmit::class,'user_id'); }


// App\Models\User.php

public function studentProfile()
{
    // এখানে user table এর student_id == Studentadmit টেবিলের stu_id
    return $this->hasOne(Studentadmit::class, 'stu_id', 'student_id');
}
// public function teacherProfile()
// {
//     return $this->hasOne(Member::class, 'th_id', 'teacher_id');
                
// }
public function teacherProfile()
{
    // 'th_id' = member table এর column, 'teacher_id' = users table column
    return $this->hasOne(Member::class, 'th_id', 'teacher_id');
}


    public function studentadmit()
    {
        return $this->hasOne(Studentadmit::class, 'stu_id', 'student_id');
    }

    // For teachers/staff
 public function member()
{
    return $this->hasOne(Member::class, 'th_id', 'teacher_id');
}



// User model





    public function batches()
    {
        return $this->belongsToMany(\App\Models\Batch::class, 'batch_teacher', 'teacher_id', 'batch_id')->withTimestamps();
    }

}
