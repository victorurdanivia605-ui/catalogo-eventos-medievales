<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('eventos', function (Blueprint $table): void {
  $table->id(); $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
  $table->string('titulo',150); $table->text('descripcion'); $table->date('fecha_evento'); $table->time('hora_inicio'); $table->time('hora_fin');
  $table->string('lugar',180); $table->string('tematica',180); $table->string('vestimenta_sugerida',300)->nullable(); $table->unsignedInteger('capacidad')->nullable(); $table->timestamp('creado_en')->nullable(); $table->timestamp('actualizado_en')->nullable();
 }); }
 public function down(): void { Schema::dropIfExists('eventos'); }
};
