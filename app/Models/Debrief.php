<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debrief extends Model
{
    protected $fillable = ['session_id', 'ai_summary', 'mood'];

    public function session()
    {
        return $this->belongsTo(StudySession::class, 'session_id');
    }
}
