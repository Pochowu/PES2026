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
       Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->string('photo')->nullable();
            $table->string('name');
            $table->integer('age');
            $table->string('nationality');
            $table->string('position');
            $table->integer('jersey_number');
            $table->decimal('salary', 10, 2);
            $table->decimal('weight', 5, 2); // en kg
            $table->decimal('height', 5, 2); // en cm
            $table->integer('speed'); // sur 100 par exemple
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
