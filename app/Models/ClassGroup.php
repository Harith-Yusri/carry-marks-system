<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassGroup extends Model
{
    protected $fillable = ['course_id', 'class_code', 'capacity'];
    protected $table = 'class_groups';

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'class_group_student', 'class_group_id', 'student_id');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
