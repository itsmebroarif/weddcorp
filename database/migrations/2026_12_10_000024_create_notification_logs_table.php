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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->string('channel', 30);
            $table->string('event', 60)->index();
            $table->string('recipient', 160)->nullable();
            $table->string('subject', 180)->nullable();
            $table->longText('body')->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->longText('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->string('external_id', 120)->nullable();
            $table->unsignedTinyInteger('retry_count')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->index('client_id');
            $table->index(['channel', 'status']);
            $table->index('created_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
