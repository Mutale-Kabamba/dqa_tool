<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the default MEAL Administrator user.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => config('admin.name'),
                'password' => config('admin.password'),
                'roles' => [User::ROLE_MEAL_OFFICER],
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
