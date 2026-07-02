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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('project_type', 100);
            $table->string('status', 50);
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->date('deadline')->nullable();
            $table->decimal('budget_plan', 18, 2)->default(0);
            $table->decimal('actual_cost', 18, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};