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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('Candidate_Name', 50);
            $table->string('Party_Name', 10);
            $table->string('Candidate_image', 255);
            $table->string('Constituency_Name', 100);
            $table->unsignedBigInteger('Election_Id');
            $table->foreign('Election_Id')->references('id')->on('elections');
            // $table->foreign('Party_Name')->references('Party_Name')->on('party');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
