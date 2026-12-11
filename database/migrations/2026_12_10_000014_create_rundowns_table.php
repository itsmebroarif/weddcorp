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
        Schema::create('rundowns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->datetime('start_time')->index();
            $table->datetime('end_time')->nullable();
            $table->string('location', 180)->nullable();
            $table->string('responsible_person', 120)->nullable();
            $table->integer('sort_order')->default(0);
            $table->string('status', 20)->default('pending')->index();

            $table->index(['client_id', 'start_time']);
            $table->index('vendor_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rundowns');
    }
};
