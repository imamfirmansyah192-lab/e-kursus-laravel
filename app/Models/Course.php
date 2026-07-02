<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
    'mentor_id',
    'title',
    'description',
    'day',
    'start_time',
    'end_time'
];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }

    public function memberCourse()
{
    return $this->hasMany(MemberCourse::class);
}
}