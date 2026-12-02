<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0009_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->string('role_title');
            $table->string('phone_no');
            $table->date('hired_on')->nullable();
            $table->string('station_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0009_crew');
    }
};
