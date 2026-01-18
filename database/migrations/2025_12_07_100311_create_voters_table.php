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
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->string('Name', 40);
            $table->string('Epic_Id', 20)->unique();
            $table->string('Gender', 10);
            $table->string('Father_Name', 40);
            $table->string('Mother_Name', 40);
            $table->string('Husband_Name', 50)->default('NO');
            $table->string('email', 255);
            $table->text('Phone_No');
            $table->text('Aadhar_No');
            $table->string('Aadhar_image', 255);
            $table->string('State', 30);
            $table->string('District', 50);
            $table->string('Constituency_Local', 100)->nullable();
            $table->string('Constituency_Parlament', 100);
            $table->string('Photo', 255);
            $table->date('DOB');
            $table->integer('Age');
            $table->string('Identity_Card', 30);
            $table->text('Card_No');
            $table->string('Identity_image', 255);
            $table->string('Martial Status', 10);
            $table->string('Current_Status', 100)->nullable();
            $table->date('Voting_Date')->nullable();
            $table->integer('Vote_Count')->default(0);
            $table->string('OTP', 10)->nullable();
            $table->datetime('OTP_Expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};
