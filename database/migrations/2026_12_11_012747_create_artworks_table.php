<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exhibition_id')->constrained()->cascadeOnDelete();
            $table->string('artist', 120);
            $table->string('title_en', 120);
            $table->string('title_tr', 120);
            $table->string('medium_en', 160);
            $table->string('medium_tr', 160);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('dimensions', 100)->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('image_path')->nullable();
            $table->string('demo_image', 48)->nullable();
            $table->timestamps();
            $table->index(['exhibition_id', 'position', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
