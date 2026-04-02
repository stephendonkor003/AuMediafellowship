<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fellow_work_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cohort_id')->nullable()->constrained()->nullOnDelete();
            $table->string('period_label');
            $table->string('focus_area')->nullable();
            $table->text('goals')->nullable();
            $table->text('deliverables')->nullable();
            $table->text('support_needed')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->index(['cohort_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fellow_work_plans');
    }
};
