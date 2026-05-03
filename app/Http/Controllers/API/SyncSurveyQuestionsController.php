<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Response;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncSurveyQuestionsController extends Controller
{
    public function syncSurveysAnswers(Request $request)
    {
        DB::beginTransaction();

        try {
            // Extraer las encuestas del request
            $surveysData = $request->input('surveys');

            foreach ($surveysData as $surveyData) {
                $surveyInfo = $surveyData['survey'];
                $responsesData = $surveyData['responses'];

                // Verificar si la encuesta ya existe por su código único
                $survey = Survey::where('code', $surveyInfo['code'])->first();

                if (!$survey) {
                    // Si no existe, crear una nueva encuesta
                    $survey = Survey::create([
                        'code' => $surveyInfo['code'],
                        'latitude' => $surveyInfo['latitude'],
                        'longitude' => $surveyInfo['longitude'],
                        'observation' => $surveyInfo['observation'],
                        'status' => $surveyInfo['status'],
                        'creation' => $surveyInfo['creation'],
                        'ending' => $surveyInfo['ending'],
                        'is_synced' => true,
                        'synced_at' => now(),
                        'user_id' => $surveyInfo['user_id'],
                    ]);
                } else {
                    // Si ya existe, actualizar los campos
                    $survey->update([
                        'latitude' => $surveyInfo['latitude'],
                        'longitude' => $surveyInfo['longitude'],
                        'observation' => $surveyInfo['observation'],
                        'status' => $surveyInfo['status'],
                        'creation' => $surveyInfo['creation'],
                        'ending' => $surveyInfo['ending'],
                        'is_synced' => true,
                        'synced_at' => now(),
                    ]);
                }

                // Procesar las respuestas asociadas a la encuesta
                foreach ($responsesData as $responseData) {
                    Response::updateOrCreate(
                        [
                            'survey_id' => $survey->id,
                            'question_id' => $responseData['question_id'],
                            'option_index' => $responseData['option_index'],
                        ],
                        [
                            'answer_text' => $responseData['answer_text'],
                            'other_text' => $responseData['other_text'],
                            'priority' => $responseData['priority'],
                            'suggestion' => $responseData['suggestion'],
                            'calification' => $responseData['calification'],
                            'observation' => $responseData['observation'],
                            'improvement_suggestion' => $responseData['improvement_suggestion'],
                            'improvement_frequency' => $responseData['improvement_frequency'],
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Encuestas y respuestas sincronizadas correctamente.'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al sincronizar los datos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
