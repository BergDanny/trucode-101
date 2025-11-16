<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $table = 'class_rooms';

    protected $fillable = [
        'code',
        'name'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'classroom_id', 'id');
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'classroom_id', 'id');
    }
}
