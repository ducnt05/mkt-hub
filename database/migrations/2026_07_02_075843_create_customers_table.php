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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('company_name', 255);
            $table->string('company_size', 50);
            $table->date('closed_date')->nullable();
            $table->decimal('setup_fee', 18, 2)->default(0);
            $table->decimal('monthly_fee', 18, 2)->default(0);
            $table->decimal('deal_value', 18, 2)->default(0);
            $table->string('status', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};