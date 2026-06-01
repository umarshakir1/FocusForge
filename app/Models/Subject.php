<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'difficulty', 'color'];

    public function sessions()
    {
        return $this->hasMany(StudySession::class, 'subject_id');
    }
}
