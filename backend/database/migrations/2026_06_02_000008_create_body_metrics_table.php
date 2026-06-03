<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('body_metrics', function (Blueprint $table) {
            $table->id();
            $table->date('recorded_at');
            $table->decimal('weight', 6, 2)->nullable();    // kg
            $table->decimal('body_fat', 5, 2)->nullable();  // %
            $table->json('measurements')->nullable();       // {chest, waist, arm, ...}
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('body_metrics');
    }
};
