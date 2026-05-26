<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('image_path')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->json('cultural_places')->nullable();
            $table->string('visit_places')->nullable();
            $table->integer('mobility_rating')->nullable();
            $table->integer('safety_rating')->nullable();
            $table->integer('population_rating')->nullable();
            $table->integer('vegetation_rating')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travels');
    }
};
