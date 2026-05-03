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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text');  // Texto de la pregunta
            $table->string('question_type'); // Tipo de pregunta (texto, opción múltiple, etc.)
            $table->integer('orden');   //Orden en el que se muestra la pregunta
            $table->json('options')->nullable(); // Opciones de selección, si aplican
            $table->boolean('has_other_option')->default(false);  // Indica si hay una opción "Otro"
            $table->integer('section')->nullable();  // Campo opcional para identificar a que seccion ira la pregunta
            $table->boolean('mandatory')->default(true);  // Campo opcional para indicar si es obligatorio
            $table->boolean('is_cedula')->default(false);  // Campo para indicar si es una cédula
            $table->string('indice')->nullable();  // Campo opcional para un índice de la pregunta
            $table->json('conditional_logic')->nullable(); // Define la lógica condicional, como un array de reglas Para las preguntas dependientes (JSON)
            $table->enum('display_width', ['full', 'half','tri'])->default('full'); // Nuevo campo para el ancho de la pregunta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
