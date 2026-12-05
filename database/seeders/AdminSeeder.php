<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create the admin account. updateOrCreate makes the seeder safe to run more than once.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@institute.test'],
            [
                'name'     => 'Admin',
                'password' => 'Admin@12345', // hashed by the User model cast
                'role'     => 'admin',
            ],
        );

        // Courses from earlier workshops had no owner: give them to the admin.
        Course::whereNull('user_id')->update(['user_id' => $admin->id]);
    }
}
