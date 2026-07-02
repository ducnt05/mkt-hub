<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kpi_actuals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->unsignedInteger('week');
            $table->unsignedInteger('year');
            $table->unsignedInteger('raw_lead')->default(0);
            $table->unsignedInteger('mql')->default(0);
            $table->unsignedInteger('sql_count')->default(0);
            $table->unsignedInteger('opportunity')->default(0);
            $table->unsignedInteger('closed_deal')->default(0);
            $table->decimal('pipeline_value', 18, 2)->default(0);
            $table->decimal('won_value', 18, 2)->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_actuals');
    }
};
