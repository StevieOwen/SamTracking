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
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->morphs('attachable');

            $table->uuid('uploaded_by');
            $table->foreign('uploaded_by')
                ->references('user_id')
                ->on('users')
                ->restrictOnDelete();

            $table->string('category');

            $table->string('original_filename');
            $table->string('disk')->default('s3');
            $table->text('file_path');

            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');

            $table->timestamp('uploaded_at');
            $table->timestamp('retention_until');
            $table->index('category');
            $table->index('retention_until');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
