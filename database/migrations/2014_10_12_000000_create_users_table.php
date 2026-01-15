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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email', 255)->charset('utf8mb4')->collation('utf8mb4_general_ci')->unique();
            $table->string('hashed_password', 255)->charset('utf8mb4')->collation('utf8mb4_general_ci');
            $table->timestamp('created_at')->useCurrent();
            $table->string('reset_token', 255)->charset('utf8mb4')->collation('utf8mb4_general_ci')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};