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
        Schema::create('animal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->string('name');
            $table->string('photo_path')->nullable();
            $table->integer('number'); // follownumber / volgnummer
            $table->text('description'); // Short description of the animal
            $table->foreignId('mother_id')->nullable()->constrained('animal')->nullOnDelete(); // ID of the mother of the animal
            $table->date('end_date')->nullable(); // Date of death of the animal or if animal is sold
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal');
    }
};
