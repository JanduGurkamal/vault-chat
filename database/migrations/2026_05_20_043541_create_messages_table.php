<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('type')->default('text');
            $table->longText('ciphertext');
            $table->string('iv', 64);
            $table->string('media_path')->nullable();
            $table->string('media_mime')->nullable();
            $table->unsignedBigInteger('media_size')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedInteger('disappear_seconds')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->boolean('is_view_once')->default(false);
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
