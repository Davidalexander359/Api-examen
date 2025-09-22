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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->date('nacimiento');
            $table->string('genero');
            $table->string('clave');
            $table->integer('tipo_identificacion');
            $table->string('identificacion');
            $table->string('celular');
            $table->string('telefono');
            $table->string('direccion');
            $table->boolean('terminos');
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('rol_id')->constrained('rols')->onDelete('cascade');
            $table->foreignId('business_id')->constrained('businesses')->onDelete('cascade');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
