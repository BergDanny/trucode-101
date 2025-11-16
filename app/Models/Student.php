<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'name',
        'phone',
        'address',
        'classroom_id'
    ];

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class, 'classroom_id', 'id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_students');
    }
}
