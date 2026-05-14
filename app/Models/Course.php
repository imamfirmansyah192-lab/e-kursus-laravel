<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'mentor_id',
        'title',
        'description'
    ];

    public function mentor()
    {
        return $this->belongsTo(Mentor::class);
    }
}