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
        Schema::create('talks', function (Blueprint $table) {
            $table->id();
            $table->string('connection', 10)->unique();
            $table->foreignId('creator_user_id')->constrained('users', 'id')->onDelete('cascade');// quem iniciou a conversa
            $table->foreignId('guest_user_id')->constrained('users', 'id')->onDelete('cascade');// convidado para a conversa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talks');
    }
};
