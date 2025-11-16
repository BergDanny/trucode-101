<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'classroom_id'
    ];

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class, 'classroom_id', 'id');
    }
}
