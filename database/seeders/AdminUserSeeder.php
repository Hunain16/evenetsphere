<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@eventsphere.edu'],
            [
                'name' => 'System Administrator',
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

        $admin->assignRole('admin');

        // Create sample organizer
        $organizer = User::firstOrCreate(
            ['email' => 'organizer@eventsphere.edu'],
            [
                'name' => 'Event Organizer',
                'email' => 'organizer@eventsphere.edu',
                'password' => Hash::make('organizer123'),
                'mobile' => '1234567891',
                'department' => 'Student Affairs',
                'enrollment_no' => 'ORG001',
                'role' => 'organizer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $organizer->assignRole('organizer');

        // Create sample participant
        $participant = User::firstOrCreate(
            ['email' => 'student@eventsphere.edu'],
            [
                'name' => 'John Doe',
                'email' => 'student@eventsphere.edu',
                'password' => Hash::make('student123'),
                'mobile' => '1234567892',
                'department' => 'Computer Science',
                'enrollment_no' => 'CS2024001',
                'role' => 'participant',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $participant->assignRole('participant');
    }
}
