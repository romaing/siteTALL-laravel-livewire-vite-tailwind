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
        Schema::create('dances', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->text('history')->nullable();
            $table->text('characteristics')->nullable();
            $table->text('program')->nullable();
            $table->string('image')->nullable();
            $table->string('tempo')->nullable();
            $table->string('style')->nullable();
            $table->string('level')->nullable();
            $table->string('ambiance')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('order')->default(0);
            $table->foreignId('media_id')->nullable()->constrained('media')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dances');
    }
};
