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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('tests')->onDelete('cascade');
            $table->enum('type', ['mcq','text','yesno','audio']);
            $table->text('prompt');
            $table->enum('prompt_script', ['arabic', 'latin'])->default('arabic');
            $table->integer('points')->default(1);
            $table->tinyInteger('difficulty')->default(1);
            $table->boolean('required')->default(true);
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
