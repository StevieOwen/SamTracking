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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('vendor_name');
            $table->string('vendor_order_reference')->nullable();
            $table->date('purchase_date');
            $table->string('currency');
            $table->decimal('total_amount',14,2)->nullable();
            $table->enum('status',['active','cancelled']);
            $table->uuid('agent_id')->nullable();
            $table->foreign('agent_id')->references('user_id')->on('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->uuid('cancelled_by')->nullable();
            $table->foreign('cancelled_by')->references('user_id')->on('users')->nullOnDelete();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
