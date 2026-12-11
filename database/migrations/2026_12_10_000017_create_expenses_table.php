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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->string('category', 80)->index();
            $table->string('description', 255);
            $table->decimal('amount', 15, 2)->default(0);
            $table->date('incurred_at')->index();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('client_id');
            $table->index('vendor_id');
            $table->index('recorded_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
