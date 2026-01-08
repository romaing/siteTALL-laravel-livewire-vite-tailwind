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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('startDate');
            $table->dateTime('endDate')->nullable();
            $table->string('location')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->enum('department', ["14", "27", "50", "61", "76", "02", "10", "28", "45", "51", "52", "53", "72", "78", "91", "95"])->nullable();
            $table->json('coordinates')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->enum('danceType', ["rock", "salsa", "tango", "valse", "chachacha", "rumba"])->nullable();
            $table->string('organizer')->nullable();
            $table->enum('source', ["eventbrite", "meetup", "scraping", "manual"])->nullable();
            $table->string('sourceUrl')->nullable();
            $table->string('imageUrl')->nullable();
            $table->dateTime('collectedAt');
            $table->boolean('validated')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

