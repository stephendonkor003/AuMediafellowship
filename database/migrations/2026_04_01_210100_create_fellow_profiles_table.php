<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fellow_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('cohort_id')->nullable()->constrained()->nullOnDelete();
            $table->string('public_name')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('headline')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('organization')->nullable();
            $table->string('role_title')->nullable();
            $table->text('bio')->nullable();
            $table->json('expertise')->nullable();
            $table->json('featured_links')->nullable();
            $table->string('avatar_path')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('x_url')->nullable();
            $table->string('website_url')->nullable();
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            $table->index(['cohort_id', 'is_public']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fellow_profiles');
    }
};
