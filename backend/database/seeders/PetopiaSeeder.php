<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PetopiaSeeder extends Seeder
{
    public function run(): void
    {
        $dataset = require __DIR__ . '/data/petopia_seed.php';

        Schema::disableForeignKeyConstraints();

        try {
            foreach ($dataset as $table => $rows) {
                if (empty($rows)) {
                    continue;
                }

                foreach (array_chunk($rows, 100) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
