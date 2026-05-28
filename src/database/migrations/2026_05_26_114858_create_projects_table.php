<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->json('tech_stack')->nullable();

            $table->string('repository_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->string('thumbnail_url')->nullable();

            $table->string('status')->default('planning');
            $table->unsignedTinyInteger('progress_percent')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_final_project')->default(false);

            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'is_featured', 'is_final_project']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};