<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('adoption_requests', 'living_images')) {
                $table->json('living_images')->nullable()->after('living_conditions');
            }
        });
    }

    public function down(): void
    {
        Schema::table('adoption_requests', function (Blueprint $table) {
            if (Schema::hasColumn('adoption_requests', 'living_images')) {
                $table->dropColumn('living_images');
            }
        });
    }
};
