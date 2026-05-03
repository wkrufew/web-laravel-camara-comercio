<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\Response;
use App\Models\Survey;
use App\Models\SyncError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FormSyncController extends Controller
{
    public function syncSurveys(Request $request)
    {
        $surveys = $request->input('surveys');
        $errors = [];

        foreach ($surveys as $surveyData) {
            DB::transaction(function () use ($surveyData, &$errors) {
                try {
                    // Validación y almacenamiento de la encuesta
                    $survey = Survey::create([
                        'code' => $surveyData['code'],
                        'observation' => $surveyData['observation'] ?? null,
                        'status' => $surveyData['status'],
                        'is_synced' => true,
                        'synced_at' => now(),
                        'user_id' => Auth::id(),
                        'created_by' => Auth::id(),
                    ]);

                    // Almacenar las respuestas asociadas
                    foreach ($surveyData['responses'] as $responseData) {
                        Response::create([
                            'survey_id' => $survey->id,
                            'question_id' => $responseData['question_id'],
                            'answer_text' => $responseData['answer_text'] ?? null,
                            'selected_options' => $responseData['selected_options'] ?? [],
                            'is_valid' => $responseData['is_valid'],
                            'synced_at' => now(),
                        ]);
                    }
                } catch (\Exception $e) {
                    // Manejo de errores de sincronización
                    $errors[] = [
                        'survey_code' => $surveyData['code'],
                        'message' => $e->getMessage()
                    ];

                    SyncError::create([
                        'survey_id' => $survey->id ?? null,
                        'user_id' => Auth::id(),
                        'error_message' => $e->getMessage(),
                    ]);
                }
            });
        }

        if (empty($errors)) {
            return response()->json(['message' => 'Sincronización exitosa'], 200);
        } else {
            return response()->json(['message' => 'Algunas encuestas no pudieron ser sincronizadas', 'errors' => $errors], 500);
        }
    }

    /**
     * Recupera todas las encuestas sincronizadas.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSurveys()
    {
        $surveys = Survey::with('responses')->where('is_synced', true)->get();
        return response()->json($surveys);
    }

    /**
     * Recupera los errores de sincronización.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSyncErrors()
    {
        $errors = SyncError::with('survey', 'user')->get();
        return response()->json($errors);
    }

    /**
     * Muestra los detalles de una encuesta específica.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSurvey($id)
    {
        $survey = Survey::with('responses')->findOrFail($id);
        return response()->json($survey);
    }

    /* public function sync(Request $request)
    {
        $request->validate([
            'forms' => 'required|array',
            'forms.*.data' => 'required|array',
            'forms.*.latitude' => 'required|numeric',
            'forms.*.longitude' => 'required|numeric',
            'forms.*.completed_at' => 'required|date',
        ]);

        $results = [];

        DB::beginTransaction();

        try {
            foreach ($request->forms as $formData) {
                $form = Form::create([
                    'user_id' => $request->user()->id,
                    'data' => $formData['data'],
                    'latitude' => $formData['latitude'],
                    'longitude' => $formData['longitude'],
                    'completed_at' => $formData['completed_at'],
                ]);

                $results[] = $form->id;
            }

            DB::commit();

            return response()->json([
                'message' => 'Forms synchronized successfully',
                'form_ids' => $results
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Synchronization failed',
                'error' => $e->getMessage()
            ], 500);
        }
    } */
}
