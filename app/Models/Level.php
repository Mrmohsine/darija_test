<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = ['slug','name','min_score','max_score','description'];

    public function attempts()
    {
        return $this->hasMany(UserAttempt::class, 'assigned_level_id');
    }
}
