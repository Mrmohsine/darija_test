<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAttempt extends Model
{
    protected $fillable = [
        'user_id','test_id','started_at','finished_at',
        'total_score','max_score','percent','assigned_level_id',
        'status','ip_address'
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class, 'attempt_id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'assigned_level_id');
    }
}
