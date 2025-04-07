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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('nom');
            $table->string('url');
            $table->foreignId('user_id');
            $table->foreignId('client_id');
            $table->foreignId('agence_id')->nullable();
            $table->foreignId('boite_id')->nullable();
            $table->string('description')->nullable();
            $table->double('taille')->default(0);
            $table->boolean('visible')->default(1);
            $table->boolean('status')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
