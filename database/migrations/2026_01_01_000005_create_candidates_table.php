<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained('elections')->cascadeOnDelete();
            $table->string('number', 10);
            $table->string('chairman_name');
            $table->string('chairman_class', 50);
            $table->string('chairman_photo')->default('paslon1.jpg');
            $table->string('vice_name');
            $table->string('vice_class', 50);
            $table->string('vice_photo')->default('paslon5.jpg');
            $table->string('motto')->nullable();
            $table->text('vision')->nullable();
            $table->json('mission')->nullable();
            $table->json('program_kerja')->nullable();
            $table->json('chairman_experience')->nullable();
            $table->json('vice_experience')->nullable();
            $table->timestamps();

            $table->unique(['election_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
