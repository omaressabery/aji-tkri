<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@immo-maroc.ma'],
            [
                'name' => 'Administrateur',
                'password' => 'password',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        $owner = User::updateOrCreate(
            ['email' => 'owner@immo-maroc.ma'],
            [
                'name' => 'Agence Immo Atlas',
                'phone' => '0522334455',
                'agency_name' => 'Immo Atlas',
                'password' => 'password',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $owner->syncRoles(['owner']);

        $user = User::updateOrCreate(
            ['email' => 'user@immo-maroc.ma'],
            [
                'name' => 'Client Test',
                'password' => 'password',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $user->syncRoles(['user']);

        User::factory(8)->create()->each(fn (User $u) => $u->syncRoles(['owner']));
    }
}
