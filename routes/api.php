<?php

//use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\FormSyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\SyncQuestionsController;
use App\Http\Controllers\Api\SyncSurveyQuestionsController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:api', 'check.banned'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);

    /** API PARA SINCRONIZAR  LAS PREGUNTAS DE LA NUVE A LA APP MOVIL */
    Route::get('/questions', [SyncQuestionsController::class, 'getQuestions']);
    Route::get('/questions/hash', [SyncQuestionsController::class, 'getQuestionsHash']);

    //Ruta para sincronizar encuestas con respuestas
    Route::post('sync-survey-answers', [SyncSurveyQuestionsController::class, 'syncSurveysAnswers']);

});

Route::post('sync-surveys', [FormSyncController::class, 'syncSurveys']); // Nueva ruta para sincronizar encuestas con respuestas
Route::get('surveys', [FormSyncController::class, 'getSurveys']); // Nueva ruta para obtener las encuestas sincronizadas
Route::get('sync-errors', [FormSyncController::class, 'getSyncErrors']); // Nueva ruta para obtener los errores de sincronización
Route::get('surveys/{id}', [FormSyncController::class, 'getSurvey']); // Nueva ruta para obtener una encuesta específica