<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MediaGallery;
use App\Models\Event;
use App\Models\User;

class MediaGallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some events and users for the media
        $events = Event::all();
        $users = User::all();

        if ($events->isEmpty() || $users->isEmpty()) {
            $this->command->info('No events or users found. Please run EventSeeder and UserSeeder first.');
            return;
        }

        // Sample media data with diverse categories
        $mediaData = [
            // Cultural Events
            [
                'caption' => 'Traditional Dance Performance',
                'description' => 'Students showcasing traditional dance forms during cultural fest',
                'file_url' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&h=600&fit=crop',
                'file_path' => 'media/cultural/dance-performance.jpg',
                'file_type' => 'image',
                'category' => 'cultural',
            ],
            [
                'caption' => 'Music Festival Highlights',
                'description' => 'Annual music festival featuring student bands and performances',
                'file_url' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop',
                'file_path' => 'media/cultural/music-festival.jpg',
                'file_type' => 'image',
                'category' => 'cultural',
            ],
            [
                'caption' => 'Art Exhibition Opening',
                'description' => 'Student artwork displayed at the annual art exhibition',
                'file_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop',
                'file_path' => 'media/cultural/art-exhibition.jpg',
                'file_type' => 'image',
                'category' => 'cultural',
            ],
            [
                'caption' => 'Drama Performance',
                'description' => 'Students performing in the annual drama competition',
                'file_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&h=600&fit=crop',
                'file_path' => 'media/cultural/drama-performance.jpg',
                'file_type' => 'image',
                'category' => 'cultural',
            ],

            // Technical Events
            [
                'caption' => 'Coding Competition',
                'description' => 'Students participating in programming challenges and hackathons',
                'file_url' => 'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=800&h=600&fit=crop',
                'file_path' => 'media/technical/coding-competition.jpg',
                'file_type' => 'image',
                'category' => 'technical',
            ],
            [
                'caption' => 'Robotics Exhibition',
                'description' => 'Innovative robotics projects and demonstrations by students',
                'file_url' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop',
                'file_path' => 'media/technical/robotics-exhibition.jpg',
                'file_type' => 'image',
                'category' => 'technical',
            ],
            [
                'caption' => 'Tech Workshop',
                'description' => 'Hands-on workshop on emerging technologies',
                'file_url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&h=600&fit=crop',
                'file_path' => 'media/technical/tech-workshop.jpg',
                'file_type' => 'image',
                'category' => 'technical',
            ],
            [
                'caption' => 'AI & ML Seminar',
                'description' => 'Seminar on Artificial Intelligence and Machine Learning',
                'file_url' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=800&h=600&fit=crop',
                'file_path' => 'media/technical/ai-seminar.jpg',
                'file_type' => 'image',
                'category' => 'technical',
            ],

            // Sports Events
            [
                'caption' => 'Basketball Championship',
                'description' => 'Inter-college basketball tournament finals',
                'file_url' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=800&h=600&fit=crop',
                'file_path' => 'media/sports/basketball-championship.jpg',
                'file_type' => 'image',
                'category' => 'sports',
            ],
            [
                'caption' => 'Football Match',
                'description' => 'Annual football tournament between departments',
                'file_url' => 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?w=800&h=600&fit=crop',
                'file_path' => 'media/sports/football-match.jpg',
                'file_type' => 'image',
                'category' => 'sports',
            ],
            [
                'caption' => 'Athletics Meet',
                'description' => 'Track and field events during sports week',
                'file_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop',
                'file_path' => 'media/sports/athletics-meet.jpg',
                'file_type' => 'image',
                'category' => 'sports',
            ],
            [
                'caption' => 'Cricket Tournament',
                'description' => 'Inter-department cricket championship',
                'file_url' => 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=800&h=600&fit=crop',
                'file_path' => 'media/sports/cricket-tournament.jpg',
                'file_type' => 'image',
                'category' => 'sports',
            ],

            // Workshops & Seminars
            [
                'caption' => 'Leadership Workshop',
                'description' => 'Professional development workshop on leadership skills',
                'file_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop',
                'file_path' => 'media/workshops/leadership-workshop.jpg',
                'file_type' => 'image',
                'category' => 'workshop',
            ],
            [
                'caption' => 'Entrepreneurship Seminar',
                'description' => 'Guest lecture on startup ecosystem and entrepreneurship',
                'file_url' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=800&h=600&fit=crop',
                'file_path' => 'media/workshops/entrepreneurship-seminar.jpg',
                'file_type' => 'image',
                'category' => 'workshop',
            ],
            [
                'caption' => 'Career Guidance Session',
                'description' => 'Career counseling and guidance for students',
                'file_url' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop',
                'file_path' => 'media/workshops/career-guidance.jpg',
                'file_type' => 'image',
                'category' => 'workshop',
            ],

            // Annual Functions
            [
                'caption' => 'Graduation Ceremony',
                'description' => 'Annual graduation ceremony and degree distribution',
                'file_url' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=600&fit=crop',
                'file_path' => 'media/annual/graduation-ceremony.jpg',
                'file_type' => 'image',
                'category' => 'annual',
            ],
            [
                'caption' => 'Fresher\'s Welcome',
                'description' => 'Welcome ceremony for new students',
                'file_url' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&h=600&fit=crop',
                'file_path' => 'media/annual/freshers-welcome.jpg',
                'file_type' => 'image',
                'category' => 'annual',
            ],
            [
                'caption' => 'Annual Day Celebration',
                'description' => 'Grand celebration of the institution\'s annual day',
                'file_url' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=600&fit=crop',
                'file_path' => 'media/annual/annual-day.jpg',
                'file_type' => 'image',
                'category' => 'annual',
            ],

            // Competitions
            [
                'caption' => 'Debate Competition',
                'description' => 'Inter-college debate championship',
                'file_url' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=800&h=600&fit=crop',
                'file_path' => 'media/competitions/debate-competition.jpg',
                'file_type' => 'image',
                'category' => 'competition',
            ],
            [
                'caption' => 'Quiz Competition',
                'description' => 'General knowledge and technical quiz competition',
                'file_url' => 'https://images.unsplash.com/photo-1606761568499-6d2451b23c66?w=800&h=600&fit=crop',
                'file_path' => 'media/competitions/quiz-competition.jpg',
                'file_type' => 'image',
                'category' => 'competition',
            ],
        ];

        // Create media entries
        foreach ($mediaData as $media) {
            // Find an event that matches the category or use a random one
            $event = $events->where('category', $media['category'])->first() ?? $events->random();
            $user = $users->random();

            MediaGallery::create([
                'event_id' => $event->id,
                'file_url' => $media['file_url'],
                'file_path' => $media['file_path'],
                'file_name' => basename($media['file_path']),
                'file_type' => $media['file_type'],
                'mime_type' => 'image/jpeg',
                'file_size' => rand(500000, 2000000), // Random file size between 500KB and 2MB
                'caption' => $media['caption'],
                'description' => $media['description'],
                'uploaded_by' => $user->id,
                'is_featured' => rand(0, 1) === 1,
                'status' => 'approved',
                'view_count' => rand(10, 500),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $this->command->info('MediaGallery seeded with ' . count($mediaData) . ' sample images across different categories.');
    }
}
