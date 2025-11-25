<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionMedia extends Model
{
    protected $fillable = ['question_id','media_type','path','meta'];

    protected $casts = [
        'meta' => 'array'
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
