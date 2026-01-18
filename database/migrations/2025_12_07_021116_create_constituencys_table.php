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
        Schema::create('constituencys', function (Blueprint $table) {
            $table->string('Constituency_Name', 100);
            $table->string('State_Name', 50);
            $table->foreign('State_Name')->references('State_Name')->on('States');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('constituencys');
    }
};
