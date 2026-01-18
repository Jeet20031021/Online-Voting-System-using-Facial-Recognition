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
        Schema::create('elections', function (Blueprint $table) {
            $table->id();
            $table->string("Election_Name", 40);
            $table->string("Election_Type", 30);
            $table->string("State", 20)->nullable();              // If the Election Type is Assembly Election
            $table->string('Constituency_Name', 40)->nullable();  // If the Election Type is Bye Election
            $table->year("Election_Year");
            $table->date("Election_Date");
            $table->string("status", 20);
            // $table->foreign("State")->references('State_Name')->on("states");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};
