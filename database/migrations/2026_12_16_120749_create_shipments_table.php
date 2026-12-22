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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('carrier');
            $table->string('tracking_number')->nullable();
            $table->date('shipment_date');
            $table->date('expected_delivery_date')->nullable();
            $table->string('tracking_url')->nullable();
            $table->string('carrier_status')->nullable();
            $table->enum('status',['awaiting_shipment_info','in_transit','awaiting_france_confirmation','received_in_france','awaiting_cameroon_reception','received_in_cameroon']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
