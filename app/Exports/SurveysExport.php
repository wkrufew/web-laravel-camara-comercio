<?php

namespace App\Exports;

use App\Models\Survey;
use App\Models\Response;
use App\Models\Question;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SurveysExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithChunkReading
{
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($fechaInicio, $fechaFin)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function chunkSize(): int
    {
        return 1000; // Ajusta según tu necesidad
    }

    public function collection()
    {
        $query = Survey::with(['responses.question', 'user']);

        if ($this->fechaInicio && $this->fechaFin) {
            $start = Carbon::createFromFormat('Y-m-d', $this->fechaInicio)->startOfDay(); 
            $end = Carbon::createFromFormat('Y-m-d', $this->fechaFin)->endOfDay();
            $query->whereBetween(DB::raw("STR_TO_DATE(ending, '%Y-%m-%dT%H:%i:%s.%fZ')"), [$start, $end]);
        }

        return $query->get();
    }

    public function styles(Worksheet $sheet)
    {
        // Estilos para las columnas generales
        $generalColumns = ['A1:J1']; // Rango para los encabezados generales
        foreach ($generalColumns as $column) {
            $sheet->getStyle($column)->getFont()->setBold(true);
            $sheet->getStyle($column)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFB6D7A8'); // Color verde claro
        }

        // Estilos para preguntas de tipo prioritized_choice
        $prioritizedChoiceColumns = ['AS1:BA1']; // Cambia los rangos según la posición real
        foreach ($prioritizedChoiceColumns as $column) {
            $sheet->getStyle($column)->getFont()->setBold(true);
            $sheet->getStyle($column)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFDDEBF7'); // Color azul claro
        }

        // Estilos para preguntas de tipo service_evaluation
        $serviceEvaluationColumns = ['BB1:CW1']; // Cambia los rangos según la posición real
        foreach ($serviceEvaluationColumns as $column) {
            $sheet->getStyle($column)->getFont()->setBold(true);
            $sheet->getStyle($column)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFF4CCCC'); // Color rojo claro
        }

        return $sheet;
    }

    public function headings(): array
    {
        $headings = [
            'ID_FORM',
            'Codigo',
            'Latitud',
            'Longitud',
            'Estado',
            'Observacion',
            'Sincronizacion',
            'Creacion F.',
            'Finalizacion F.',
            'Usuario',
        ];

        $questions = Question::orderBy('orden')->get();
        foreach ($questions as $question) {
            if ($question->question_type != 'title_only') {
                if ($question->question_type == 'prioritized_choice') {
                    // Agregar tres conjuntos de encabezados para cada opción priorizada
                    for ($i = 1; $i <= 3; $i++) {
                        $headings[] = "{$question->question_text} - Opción {$i}";
                        $headings[] = "{$question->question_text} - Prioridad {$i}";
                        $headings[] = "{$question->question_text} - Sugerencia {$i}";
                    }
                } elseif ($question->question_type == 'service_evaluation') {
                    // Deserializar el JSON para obtener cada opción en 'service_evaluation'
                    $options = json_decode($question->options, true);
                    foreach ($options as $option) {
                        $headings[] = "{$question->question_text} - {$option} - Calificación";
                        $headings[] = "{$question->question_text} - {$option} - Observación";
                        $headings[] = "{$question->question_text} - {$option} - Sugerencia de Mejoramiento";
                        $headings[] = "{$question->question_text} - {$option} - Frecuencia de Mejoramiento";
                    }
                } else {
                    // Para otros tipos de preguntas, solo agregar el encabezado de la respuesta
                    $headings[] = $question->question_text;
                }
            }
        }

        return $headings;
    }

    public function map($survey): array
    {
        $row = [
            $survey->id,
            $survey->code,
            $survey->latitude,
            $survey->longitude,
            $survey->status,
            $survey->observation,
            $survey->synced_at,
            $survey->creation,
            $survey->ending,
            $survey->user ? $survey->user->name : 'N/A',
        ];

        $questions = Question::orderBy('orden')->get();
        foreach ($questions as $question) {
            // Excluir preguntas de tipo 'title_only'
            if ($question->question_type == 'title_only') {
                continue;
            }

            // Obtener respuestas asociadas a la pregunta en esta encuesta
            $responses = $survey->responses->where('question_id', $question->id);

            if ($responses->isNotEmpty()) {
                foreach ($responses as $response) {
                    if ($question->question_type == 'prioritized_choice') {
                        // Agregar las opciones específicas de 'prioritized_choice'
                        $row[] = $response->answer_text ?? ''; // La opción seleccionada
                        $row[] = $response->priority ?? '';
                        $row[] = $response->suggestion ?? '';
                    } elseif ($question->question_type == 'service_evaluation') {
                        // Agregar las opciones específicas de 'service_evaluation'
                        $row[] = $response->calification ?? '';
                        
                        if ($response->calification < 4) {
                            // Agregar observación, sugerencia de mejora y frecuencia si calificación es menor a 4
                            $row[] = $response->observation ?? '';
                            $row[] = $response->improvement_suggestion ?? '';
                            $row[] = $response->improvement_frequency ?? '';
                        } else {
                            // Rellenar con guiones si no se aplica
                            $row[] = '';
                            $row[] = '';
                            $row[] = '';
                        }
                    } else {
                        // Para otros tipos de preguntas, solo mostrar la respuesta
                        $row[] = $response->answer_text ?? '';
                    }
                }
            } else {
                // Rellenar con guiones para preguntas sin respuesta
                if ($question->question_type == 'prioritized_choice') {
                    $row[] = ''; // Opción seleccionada
                    $row[] = ''; // Prioridad
                    $row[] = ''; // Sugerencia
                } elseif ($question->question_type == 'service_evaluation') {
                    $row[] = ''; // Calificación
                    $row[] = ''; // Observación
                    $row[] = ''; // Mejoramiento
                    $row[] = ''; // Periodicidad
                } else {
                    $row[] = '';
                }
            }
        }

        return $row;
    }
}
