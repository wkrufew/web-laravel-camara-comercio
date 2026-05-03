<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $role2 = Role::firstOrCreate(['name' => 'Supervisor']);
        $role3 = Role::firstOrCreate(['name' => 'Encuestador']);

        //$users = User::factory()->count(100)->create();// create 100 users
        $users = User::factory(100)->create();

        $randomUsersS = $users->random(2);
        $randomUsersE = $users->random(6);

        foreach ($randomUsersS as $userS) {
            $userS->assignRole($role2);
        }

        foreach ($randomUsersE as $userE) {
            $userE->assignRole($role3);
        }

        $user = User::create([
            'name' => 'Administrador',
            'email' => 'administrador@hotmail.com',
            'document' => '0603640103',
            'phone' => '0983935029',
            'password' => bcrypt('9administrador3'),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($role);
    }
}
