<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Extensions\Installer\Database\Seeders\DatabaseSeeder as TrendyDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(TrendyDatabaseSeeder::class);
    }
}
