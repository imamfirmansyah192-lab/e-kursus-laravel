<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $fillable = [
        'name',
        'job'
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}