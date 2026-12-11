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
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 20)->default('whatsapp')->index();
            $table->string('key', 80);
            $table->string('name', 120);
            $table->text('body');
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);

            $table->unique(['channel', 'key']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_templates');
    }
};
