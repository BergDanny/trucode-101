<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = "courses";

    protected $fillable = [
        'code',
        'name',
        'description',
        'credit_hours',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
}
