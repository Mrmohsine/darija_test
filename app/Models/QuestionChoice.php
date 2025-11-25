<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionChoice extends Model
{
    protected $fillable = ['question_id','text','is_correct','order_index'];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
