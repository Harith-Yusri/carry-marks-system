<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = ['class_group_id', 'name', 'type', 'weightage', 'max_marks'];

    public function classGroup()
    {
        return $this->belongsTo(ClassGroup::class);
    }

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
