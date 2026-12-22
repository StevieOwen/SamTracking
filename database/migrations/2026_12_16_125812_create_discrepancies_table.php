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
        Schema::create('discrepancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->onDelete('cascade');
            $table->uuid('reported_by')->nullable();
            $table->foreign('reported_by')->references('user_id')->on('users')->nullOnDelete();
            $table->uuid('assigned_to')->nullable();
            $table->foreign('assigned_to')->references('user_id')->on('users')->nullOnDelete();
            $table->string('type');
            $table->string('description');
            $table->string('resolution');
            $table->enum('status',['open','investigating','resolved','closed']);
            $table->timestamp('resolved_at');
            $table->uuid('resolved_by')->nullable();
            $table->foreign('resolved_by')->references('user_id')->on('users')->nullOnDelete();
            $table->string('stage');
            $table->uuid('closed_by')->nullable();
            $table->foreign('closed_by')->references('user_id')->on('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discrepancies');
    }
};
