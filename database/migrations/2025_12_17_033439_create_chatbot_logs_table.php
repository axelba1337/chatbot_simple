<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chatbot_session_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['user', 'bot']);
            $table->text('message');
            $table->json('raw_response')->nullable(); // Debugging response asli AI
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chatbot_logs');
    }
};