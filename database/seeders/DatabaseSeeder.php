<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
   public function run(): void
    {
        // call the seeder classes in their correct order of dependency
        $this->call(RoleSeeder::class);
    }
}
