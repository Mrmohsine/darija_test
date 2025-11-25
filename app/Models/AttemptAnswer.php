<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    protected $fillable = [
        'attempt_id','question_id','selected_choice_id',
        'answer','points_awarded','is_correct','feedback'
    ];

    public function attempt()
    {
        return $this->belongsTo(UserAttempt::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function choice()
    {
        return $this->belongsTo(QuestionChoice::class, 'selected_choice_id');
    }
}
