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
        Schema::create('publication_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('day_of_week', [
                'monday', 
                'tuesday', 
                'wednesday', 
                'thursday', 
                'friday', 
                'saturday', 
                'sunday'
            ]);
            $table->time('time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['user_id', 'day_of_week']);
            $table->index(['user_id', 'is_active']);
            
            // Restricción única para evitar horarios duplicados
            $table->unique(['user_id', 'day_of_week', 'time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_schedules');
    }
};
