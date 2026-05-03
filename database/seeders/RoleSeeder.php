<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create(['name' => 'Super Admin']);
        $role->permissions()->attach([1, 2, 3]);

        $role2 = Role::create(['name' => 'Supervisor']);
        $role2->permissions()->attach(4);

        $role3 = Role::create(['name' => 'Encuestador']);
        $role3->permissions()->attach(5);
    }
}
