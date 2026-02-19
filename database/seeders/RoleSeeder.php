<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'Admin',
            'description' => 'Administrator',
        ]);

        Role::create([
            'name' => 'Trainer',
            'description' => 'This is a trainer',
        ]);
        Role::create([
            'name' => 'User',
            'description' => 'This is a normal user',
        ]);
        Role::create([
            'name' => 'Staff',
            'description' => 'This is a member of staff',
        ]);
    }
}
