<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            $table->string('block_name');
            $table->text('description')->nullable();
            $table->integer('healthy')->default(0);
            $table->integer('infested')->default(0); // For pest/bagworm
            $table->integer('unhealthy')->default(0); // For Ganoderma/non-pest
            $table->integer('total')->default(0);
            $table->decimal('health_percentage', 5, 2)->default(0.00);
            $table->string('result_image')->nullable();
            $table->string('geojson')->nullable();
            $table->json('tiles')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
