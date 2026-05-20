<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('vault_id')->unique()->after('name');
            $table->string('display_name')->nullable()->after('vault_id');
            $table->text('bio')->nullable();
            $table->string('avatar_path')->nullable();
            $table->timestamp('last_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['vault_id', 'display_name', 'bio', 'avatar_path', 'last_seen_at']);
        });
    }
};
