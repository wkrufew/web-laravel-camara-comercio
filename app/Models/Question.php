<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_text',
        'question_type',
        'orden',
        'options',
        'section',
        'mandatory',
        'has_other_option',
        'conditional_logic',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'options' => 'array',  // Para que el campo JSON se maneje como un array
        'mandatory' => 'boolean',
        'has_other_option' => 'boolean',
        'conditional_logic' => 'array',
    ];

    /**
     * Relación con el modelo `Response`.
     * Una pregunta puede tener muchas respuestas.
     */
    public function responses()
    {
        return $this->hasMany(Response::class);
    }
}
