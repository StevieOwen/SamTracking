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
        Schema::create('discrepancy_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discrepancy_id')->constrained()->onDelete('cascade');
            $table->uuid('assigned_to')->nullable();
            $table->foreign('assigned_to')->references('user_id')->on('users')->nullOnDelete();
            $table->uuid('assigned_by')->nullable();
            $table->foreign('assigned_by')->references('user_id')->on('users')->nullOnDelete();
            $table->string('reason');
            $table->timestamp('assigned_at');
            $table->index(['discrepancy_id', 'assigned_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discrepancy_assignments');
    }
};
