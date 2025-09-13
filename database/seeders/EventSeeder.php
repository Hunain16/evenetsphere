<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizer = User::where('role', 'organizer')->first();
        $admin = User::where('role', 'admin')->first();

        if (!$organizer || !$admin) {
            return;
        }

        $events = [
            [
                'title' => 'Annual Tech Fest 2024',
                'description' => 'Join us for the biggest technology festival of the year! Featuring workshops, competitions, and keynote speakers from top tech companies.',
                'event_date' => Carbon::now()->addDays(15),
                'start_time' => '09:00',
                'end_time' => '17:00',
                'venue' => 'Main Auditorium',
                'category' => 'technical',
                'organizer_id' => $organizer->id,
                'max_participants' => 500,
                'registration_fee' => 100.00,
                'requirements' => 'Bring your laptop and student ID',
                'status' => 'published',
                'is_featured' => true,
                'registration_deadline' => Carbon::now()->addDays(10),
                'tags' => ['technology', 'programming', 'innovation', 'competition'],
            ],
            [
                'title' => 'Cultural Night - Diwali Celebration',
                'description' => 'Celebrate the festival of lights with traditional performances, food stalls, and cultural activities.',
                'event_date' => Carbon::now()->addDays(7),
                'start_time' => '18:00',
                'end_time' => '22:00',
                'venue' => 'College Ground',
                'category' => 'cultural',
                'organizer_id' => $admin->id,
                'max_participants' => 1000,
                'registration_fee' => 0.00,
                'requirements' => 'Traditional dress encouraged',
                'status' => 'published',
                'is_featured' => true,
                'registration_deadline' => Carbon::now()->addDays(5),
                'tags' => ['cultural', 'festival', 'traditional', 'celebration'],
            ],
            [
                'title' => 'Web Development Workshop',
                'description' => 'Learn modern web development with React, Node.js, and MongoDB. Hands-on workshop for beginners.',
                'event_date' => Carbon::now()->addDays(3),
                'start_time' => '10:00',
                'end_time' => '16:00',
                'venue' => 'Computer Lab 1',
                'category' => 'workshop',
                'organizer_id' => $organizer->id,
                'max_participants' => 30,
                'registration_fee' => 50.00,
                'requirements' => 'Basic programming knowledge required',
                'status' => 'published',
                'is_featured' => false,
                'registration_deadline' => Carbon::now()->addDays(1),
                'tags' => ['web development', 'react', 'nodejs', 'workshop'],
            ],
            [
                'title' => 'Inter-College Sports Meet',
                'description' => 'Annual sports competition featuring cricket, football, basketball, and athletics.',
                'event_date' => Carbon::now()->addDays(20),
                'start_time' => '08:00',
                'end_time' => '18:00',
                'venue' => 'Sports Complex',
                'category' => 'sports',
                'organizer_id' => $admin->id,
                'max_participants' => 200,
                'registration_fee' => 25.00,
                'requirements' => 'Medical certificate required for participation',
                'status' => 'published',
                'is_featured' => false,
                'registration_deadline' => Carbon::now()->addDays(15),
                'tags' => ['sports', 'competition', 'athletics', 'team'],
            ],
            [
                'title' => 'AI and Machine Learning Seminar',
                'description' => 'Expert talk on the latest trends in AI and ML by industry professionals.',
                'event_date' => Carbon::now()->addDays(12),
                'start_time' => '14:00',
                'end_time' => '17:00',
                'venue' => 'Seminar Hall',
                'category' => 'seminar',
                'organizer_id' => $organizer->id,
                'max_participants' => 150,
                'registration_fee' => 0.00,
                'requirements' => 'Basic understanding of programming concepts',
                'status' => 'published',
                'is_featured' => false,
                'registration_deadline' => Carbon::now()->addDays(8),
                'tags' => ['AI', 'machine learning', 'seminar', 'technology'],
            ],
        ];

        foreach ($events as $eventData) {
            Event::create($eventData);
        }
    }
}
