<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id', 'version_number', 'survey_data'
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}
