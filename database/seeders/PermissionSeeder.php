<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create([
            'name' => 'Ver Dashboard'
        ]);

        Permission::create([
            'name' => 'Generar Roles y Permisos'
        ]);

        Permission::create([
            'name' => 'Asignacion Roles'
        ]);

        Permission::create([
            'name' => 'Supervisor Campo'
        ]);

        Permission::create([
            'name' => 'Encuestador'
        ]);
    }
}
