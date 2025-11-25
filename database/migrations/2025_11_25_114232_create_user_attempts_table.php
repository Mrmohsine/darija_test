<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('user_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('test_id')->constrained('tests')->onDelete('cascade');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->decimal('total_score', 6, 2)->nullable();
            $table->integer('max_score')->nullable();
            $table->decimal('percent', 5, 2)->nullable();
            $table->foreignId('assigned_level_id')->nullable()->constrained('levels')->nullOnDelete();
            $table->enum('status', ['in_progress', 'completed', 'review_pending'])->default('in_progress');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_attempts');
    }
};
