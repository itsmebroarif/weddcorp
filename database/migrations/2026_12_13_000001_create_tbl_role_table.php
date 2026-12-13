<?php

use App\Core\Support\Permissions;
use App\Modules\Auth\Support\RoleDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_role', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 30)->unique();
            $table->string('label', 60);

            foreach (Permissions::columns() as $column) {
                $table->boolean($column)->default(false);
            }

            $table->timestamps();
        });

        // Role dasar harus ada sejak migrasi agar gate tidak mengunci semua user.
        foreach (RoleDefaults::all() as $name => $definition) {
            $row = [
                'name' => $name,
                'label' => $definition['label'],
                'created_at' => now(),
                'updated_at' => now(),
            ];

            foreach ($definition['permissions'] as $permission => $allowed) {
                $row[Permissions::column($permission)] = $allowed ? 1 : 0;
            }

            DB::table('tbl_role')->insert($row);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_role');
    }
};
