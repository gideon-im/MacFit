<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(1000)->create();
        // call the seeder classes in their correct order of dependency
        // $this->call(RoleSeeder::class);
    }
}
