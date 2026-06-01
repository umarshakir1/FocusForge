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
        Schema::create('debriefs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->unique()->constrained('study_sessions')->onDelete('cascade');
            $table->text('ai_summary')->nullable();
            $table->tinyInteger('mood')->nullable()->comment('1-5');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debriefs');
    }
};
