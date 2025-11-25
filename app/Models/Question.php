<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'test_id','type','prompt','prompt_script','points','difficulty','required','order_index'
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function choices()
    {
        return $this->hasMany(QuestionChoice::class);
    }

    public function media()
    {
        return $this->hasMany(QuestionMedia::class);
    }
}
