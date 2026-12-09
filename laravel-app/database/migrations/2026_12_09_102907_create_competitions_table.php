<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('status', ['upcoming', 'ended'])->default('upcoming')->index();
            $table->string('status_badge')->nullable();
            $table->string('matchup_label')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('venue');
            $table->string('city', 100);
            $table->string('banner_image')->nullable();
            $table->text('summary')->nullable();
            $table->json('divisions')->nullable();
            $table->json('rules')->nullable();
            $table->json('schedule')->nullable();
            $table->json('results')->nullable();
            $table->json('gallery')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};
