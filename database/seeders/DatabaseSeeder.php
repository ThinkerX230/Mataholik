<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PenyakitSeeder::class,
            GejalaSeeder::class,
            PertanyaanSeeder::class,
            CfPakarSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
