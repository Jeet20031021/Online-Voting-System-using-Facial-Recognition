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
        Schema::create('party', function (Blueprint $table) {
            $table->string("Party_Name", 10);
            $table->string('Symbol', 255);
            $table->string('Party_Presedent_Name', 40);
            $table->string('Party_email_id', 255)->unique();
            $table->longtext('Description');
            $table->longtext('Address');
            $table->primary('Party_Name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('party');
    }
};
