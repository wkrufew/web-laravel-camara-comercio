<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('responses', function (Blueprint $table) {
            $table->id();
            $table->text('answer_text')->nullable();
            $table->text('other_text')->nullable();
            $table->integer('priority')->nullable();  // Prioridad asignada (1, 2, o 3)
            $table->text('suggestion')->nullable();  // Sugerencia asociada
            $table->integer('calification')->nullable();  // Calificación numérica
            $table->text('observation')->nullable();  // Observación
            $table->text('improvement_suggestion')->nullable();  // Sugerencia de mejoramiento
            $table->string('improvement_frequency')->nullable();  // Frecuencia de mejoramiento
            $table->integer('option_index')->nullable();  // Para distinguir entre las múltiples opciones seleccionadas
                        
            $table->unsignedBigInteger('survey_id');
            $table->unsignedBigInteger('question_id');

            $table->foreign('survey_id')->references('id')->on('surveys')->onDelete('cascade');
            $table->foreign('question_id')->references('id')->on('questions')->onDelete('cascade');

            // Clave única que incluye el índice de opción
            $table->unique(['survey_id', 'question_id', 'option_index']);
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};
