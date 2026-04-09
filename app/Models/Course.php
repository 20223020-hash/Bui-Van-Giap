<?php

namespace App\Models;


use App\Models\Lesson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Enrollment;
use App\Models\Student;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'price', 'description', 'image', 'status'
    ];

    // 1 course có nhiều lesson
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // 1 course có nhiều enrollment
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // nhiều học viên qua bảng trung gian
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }
}