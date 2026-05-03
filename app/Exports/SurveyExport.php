<?php

namespace App\Exports;

use App\Models\Survey;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Response;

class SurveyExport implements FromCollection, WithHeadings, WithMapping
{
    protected $surveyId;

    public function __construct($surveyId = null)
    {
        $this->surveyId = $surveyId;
    }
    
    public function collection()
    {
        if ($this->surveyId) {
            // Exportar respuestas de una encuesta específica
            return Response::where('survey_id', $this->surveyId)->with('question', 'user')->get();
        } else {
            // Exportar todas las respuestas
            return Response::with('question', 'user')->get();
        }
    }
    
    public function headings(): array
    {
        return [
            'ID de Respuesta',
            'ID de Usuario',
            'Nombre de Usuario',
            'ID de Encuesta',
            'Título de la Encuesta',
            'Pregunta',
            'Respuesta',
            'Fecha de Respuesta'
        ];
    }
    
    public function map($response): array
    {
        return [
            $response->id,
            $response->user->id ?? 'N/A',
            $response->user->name ?? 'Anónimo',
            $response->survey_id,
            $response->question->survey->title,
            $response->question->text,
            $response->response,
            $response->created_at
        ];
    }
}
