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
        Schema::create('aspirantes', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->string('correo');
            $table->string('telefono')->nullable();

            $table->foreignId('universidad_id')
                  ->constrained('universidades')
                  ->cascadeOnDelete();

            $table->foreignId('carrera_id')
                  ->constrained('carreras')
                  ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirantes');
    }
};
