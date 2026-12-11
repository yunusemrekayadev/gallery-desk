<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exhibitions', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('title_en', 120);
            $table->string('title_tr', 120);
            $table->text('description_en');
            $table->text('description_tr');
            $table->string('venue_en', 120);
            $table->string('venue_tr', 120);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['published_at', 'starts_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibitions');
    }
};
