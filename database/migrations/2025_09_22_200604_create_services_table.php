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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('abreviatura');
            $table->string('nombre');
            $table->text('descripcion');
            $table->Integer('tiempo_estimado');
            $table->decimal('precio');
            $table->Integer('orden_visual');
            $table->text('recomendaciones');
            $table->boolean('requiere_cita');
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
