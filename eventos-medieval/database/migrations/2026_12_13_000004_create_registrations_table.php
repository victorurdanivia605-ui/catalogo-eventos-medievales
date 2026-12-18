<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('inscripciones', function (Blueprint $table): void {
  $table->id(); $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete(); $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
  $table->string('nombre_asistente',120); $table->string('correo_asistente',180); $table->string('telefono',40)->nullable(); $table->string('estado',20)->default('confirmed'); $table->timestamp('creado_en')->nullable(); $table->timestamp('actualizado_en')->nullable();
  $table->unique(['evento_id','correo_asistente']);
 }); }
 public function down(): void { Schema::dropIfExists('inscripciones'); }
};
