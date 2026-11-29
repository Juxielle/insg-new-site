<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resultats_concours', function (Blueprint $table) {
            $table->string('matricule', 50)->primary();
            $table->string('code_hash');
            $table->string('tour_1')->nullable();
            $table->string('tour_2')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resultats_concours');
    }
};
