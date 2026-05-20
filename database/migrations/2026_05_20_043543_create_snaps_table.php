<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('snaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->longText('ciphertext');
            $table->string('iv', 64);
            $table->string('media_path');
            $table->string('media_mime');
            $table->unsignedInteger('duration_seconds')->default(10);
            $table->timestamp('expires_at');
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('screenshot_at')->nullable();
            $table->timestamps();

            $table->index(['recipient_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('snaps');
    }
};
