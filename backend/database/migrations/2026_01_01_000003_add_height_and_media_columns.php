<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (!Schema::hasColumn('pets', 'height')) {
                $table->decimal('height', 5, 2)->nullable()->after('weight');
            }
        });

        Schema::table('lost_pet_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('lost_pet_reports', 'images')) {
                $table->json('images')->nullable()->after('description');
            }
        });

        Schema::table('adoption_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('adoption_posts', 'images')) {
                $table->json('images')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (Schema::hasColumn('pets', 'height')) {
                $table->dropColumn('height');
            }
        });
        Schema::table('lost_pet_reports', function (Blueprint $table) {
            if (Schema::hasColumn('lost_pet_reports', 'images')) {
                $table->dropColumn('images');
            }
        });
        Schema::table('adoption_posts', function (Blueprint $table) {
            if (Schema::hasColumn('adoption_posts', 'images')) {
                $table->dropColumn('images');
            }
        });
    }
};
