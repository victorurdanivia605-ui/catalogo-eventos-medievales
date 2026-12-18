<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('usuarios', function (Blueprint $table): void {
  $table->id(); $table->string('nombre',120); $table->string('correo',180)->unique(); $table->string('contrasena'); $table->string('rol',20)->default('attendee'); $table->string('token_recordar',100)->nullable(); $table->timestamp('creado_en')->nullable(); $table->timestamp('actualizado_en')->nullable();
 }); }
 public function down(): void { Schema::dropIfExists('usuarios'); }
};
