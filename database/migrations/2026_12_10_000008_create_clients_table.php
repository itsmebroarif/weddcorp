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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->char('uuid', 36)->unique();
            $table->string('groom_name', 120);
            $table->string('bride_name', 120);
            $table->string('phone', 20)->index();
            $table->string('email', 160)->nullable()->index();
            $table->date('wedding_date')->index();
            $table->string('venue_name', 180)->nullable();
            $table->unsignedInteger('guest_count')->default(0);
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->string('lead_source', 30)->default('landing_page')->index();
            $table->string('status', 30)->default('inquiry')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('total_budget', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->datetime('preferred_meeting_date')->nullable();
            $table->string('google_calendar_event_id', 120)->nullable();
            $table->timestamp('deal_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();

            $table->index('package_id');
            $table->index('assigned_to');
            $table->index(['status', 'created_at']);
            $table->index('created_at');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
