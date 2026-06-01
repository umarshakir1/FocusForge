<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distraction extends Model
{
    public $timestamps = false;

    protected $fillable = ['session_id', 'note', 'logged_at'];

    protected $casts = ['logged_at' => 'datetime'];

    public function session()
    {
        return $this->belongsTo(StudySession::class, 'session_id');
    }
}
