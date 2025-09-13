<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@eventsphere.edu'],
            [
                'name' => 'Admin User',
                'email' => 'admin@eventsphere.edu',
                'password' => Hash::make('admin123'),
                'mobile' => '1234567890',
                'department' => 'Administration',
                'enrollment_no' => 'ADMIN001',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Organizer User
        User::updateOrCreate(
            ['email' => 'organizer@eventsphere.edu'],
            [
                'name' => 'Event Organizer',
                'email' => 'organizer@eventsphere.edu',
                'password' => Hash::make('organizer123'),
                'mobile' => '1234567891',
                'department' => 'Event Management',
                'enrollment_no' => 'ORG001',
                'role' => 'organizer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Participant User
        User::updateOrCreate(
            ['email' => 'student@eventsphere.edu'],
            [
                'name' => 'Student Participant',
                'email' => 'student@eventsphere.edu',
                'password' => Hash::make('student123'),
                'mobile' => '1234567892',
                'department' => 'Computer Science',
                'enrollment_no' => 'CS001',
                'role' => 'participant',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Test users created successfully!');
        $this->command->info('Admin: admin@eventsphere.edu / admin123');
        $this->command->info('Organizer: organizer@eventsphere.edu / organizer123');
        $this->command->info('Participant: student@eventsphere.edu / student123');
    }
}
