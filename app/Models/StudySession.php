<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    protected $table = 'study_sessions';

    protected $fillable = ['subject_id', 'planned_minutes', 'actual_minutes', 'status', 'date'];

    protected $casts = ['date' => 'date'];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function distractions()
    {
        return $this->hasMany(Distraction::class, 'session_id');
    }

    public function debrief()
    {
        return $this->hasOne(Debrief::class, 'session_id');
    }
}
