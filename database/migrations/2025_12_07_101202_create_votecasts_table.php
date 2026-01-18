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
        Schema::create('votecasts', function (Blueprint $table) {
            $table->string('Epic_Id', 20);
            $table->integer('Vote_Attempt')->default(0);
            $table->string('Authenticate', 10)->default('NO');
            $table->string('Vote_Cast', 10)->default('NO');
            $table->date('Vote_Cast_Date')->nullable();
            $table->time('Vote_Cast_Time')->nullable();
            $table->primary('Epic_Id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votecasts');
    }
};
