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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('photo_path')->nullable();
            $table->string('intro'); // Short description of group, around 2 to 4 sentences
            $table->string('food'); // Food that the animals in the group eat
            $table->string('origin'); // Origin region of the group
            $table->tinyInteger('litter_size'); // Average number of babies born in a litter
            $table->tinyInteger('child_friendly'); // 0 - 100, how friendly the animals are to children
            $table->tinyInteger('endangered'); // 0 - 100, how endangered the animals are
            $table->smallInteger('adult_from'); // years, how old the animals become adults
            $table->smallInteger('life_expectancy'); //years, how long the animals live
            $table->boolean('feeding')->default(false); // true - false if true, visitors are allowed to feed the animals
            $table->boolean('entrance')->default(false); // true - false if true, visitors are allowed to enter the area
            $table->boolean('petting')->default(false); // true - false if true, visitors are allowed to pet the animals in the group
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
