<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('tokens_api', function (Blueprint $table): void {
  $table->id(); $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete(); $table->string('hash_token',64)->unique(); $table->string('nombre')->default('web'); $table->timestamp('ultimo_uso')->nullable(); $table->timestamp('creado_en')->nullable(); $table->timestamp('actualizado_en')->nullable();
 }); }
 public function down(): void { Schema::dropIfExists('tokens_api'); }
};
