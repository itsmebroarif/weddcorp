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
        Schema::create('client_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('category', 50)->default('Umum');
            $table->string('phone', 20)->nullable();
            $table->string('table_number', 20)->nullable();
            $table->string('group_name', 80)->nullable();
            $table->string('notes', 255)->nullable();

            $table->index(['client_id', 'table_number']);
            $table->index(['client_id', 'category']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_guests');
    }
};
