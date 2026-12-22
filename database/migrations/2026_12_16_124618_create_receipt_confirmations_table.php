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
        Schema::create('receipt_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->onDelete('cascade');
            $table->uuid('confirmed_by')->nullable();
            $table->foreign('confirmed_by')->references('user_id')->on('users')->nullOnDelete();
            $table->enum('stage',['france','cameroon']);
            $table->enum('result',['received','received_with_exception','not_received']);
            $table->index(['shipment_id', 'stage']);
            $table->timestamp('confirmed_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_confirmations');
    }
};
