<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id', 'question_id', 'answer_text', 'option_index', 'other_text', 'priority', 'suggestion', 'calification', 'observation', 'improvement_suggestion', 'improvement_frequency' 
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
