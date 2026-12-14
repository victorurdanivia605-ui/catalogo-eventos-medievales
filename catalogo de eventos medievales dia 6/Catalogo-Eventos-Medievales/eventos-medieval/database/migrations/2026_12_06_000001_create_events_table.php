<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('events',function(Blueprint $table):void {
 $table->id(); $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
 $table->string('title',150); $table->text('description'); $table->date('event_date'); $table->time('start_time'); $table->time('end_time');
 $table->string('location',180); $table->string('theme',180); $table->string('clothing_suggestion',300)->nullable(); $table->unsignedInteger('capacity')->nullable(); $table->timestamps();
 }); } public function down():void { Schema::dropIfExists('events'); } };