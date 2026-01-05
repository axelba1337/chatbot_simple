<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chatbot_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_token')->unique(); // UUID atau unique string
            $table->json('metadata')->nullable(); // Menyimpan info user/device
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chatbot_sessions');
    }
};