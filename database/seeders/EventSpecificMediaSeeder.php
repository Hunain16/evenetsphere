<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\MediaGallery;
use App\Models\User;

class EventSpecificMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a user to associate with uploads (preferably an organizer)
        $uploader = User::where('role', 'organizer')->first() ?? User::first();
        
        if (!$uploader) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        // Define specific images for each event type based on title keywords
        $eventImages = [
            // Cultural Events
            'Cultural Night' => [
                'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop', // Concert stage
                'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop', // Dance performance
                'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=600&fit=crop', // Cultural show
            ],
            'Diwali Celebration' => [
                'https://images.unsplash.com/photo-1605379399642-870262d3d051?w=800&h=600&fit=crop', // Diwali lights
                'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop', // Diwali celebration
                'https://images.unsplash.com/photo-1540979388789-6cee28a1cdc9?w=800&h=600&fit=crop', // Festival lights
            ],
            'Art Exhibition' => [
                'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?w=800&h=600&fit=crop', // Art gallery
                'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800&h=600&fit=crop', // Art exhibition
                'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop', // Art display
            ],
            'Music Festival' => [
                'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop', // Music concert
                'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop', // Live music
                'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=600&fit=crop', // Festival crowd
            ],

            // Technical Events
            'Tech Fest' => [
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop', // Technology
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop', // Tech conference
                'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=800&h=600&fit=crop', // Innovation
            ],
            'AI & ML Seminar' => [
                'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800&h=600&fit=crop', // AI/ML
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop', // Technology
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop', // Tech seminar
            ],
            'Robotics Exhibition' => [
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop', // Robotics
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop', // Technology
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop', // Innovation
            ],

            // Sports Events
            'Athletics Meet' => [
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop', // Athletics track
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop', // Sports
                'https://images.unsplash.com/photo-1544717297-fa95b6ee9643?w=800&h=600&fit=crop', // Running
            ],
            'Cricket Tournament' => [
                'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=800&h=600&fit=crop', // Cricket
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop', // Sports field
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop', // Stadium
            ],
            'Inter-College Sports' => [
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop', // Sports
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop', // Competition
                'https://images.unsplash.com/photo-1544717297-fa95b6ee9643?w=800&h=600&fit=crop', // Athletes
            ],

            // Workshops
            'Web Development Workshop' => [
                'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop', // Coding workshop
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop', // Programming
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop', // Learning
            ],
            'Entrepreneurship Seminar' => [
                'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop', // Business seminar
                'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&h=600&fit=crop', // Conference
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop', // Workshop
            ],

            // Competitions
            'Debate Competition' => [
                'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop', // Debate
                'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&h=600&fit=crop', // Speaking
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop', // Competition
            ],

            // Annual Events
            'Annual Day' => [
                'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800&h=600&fit=crop', // Graduation
                'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=600&fit=crop', // Celebration
                'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=800&h=600&fit=crop', // Event
            ]
        ];

        // Get all events and add relevant images
        $events = Event::all();
        
        foreach ($events as $event) {
            // Find matching images based on event title
            $matchingImages = [];
            
            foreach ($eventImages as $keyword => $images) {
                if (stripos($event->title, $keyword) !== false) {
                    $matchingImages = $images;
                    break;
                }
            }
            
            // If no specific match, use category-based images
            if (empty($matchingImages)) {
                switch (strtolower($event->category)) {
                    case 'cultural':
                        $matchingImages = $eventImages['Cultural Night'];
                        break;
                    case 'technical':
                        $matchingImages = $eventImages['Tech Fest'];
                        break;
                    case 'sports':
                        $matchingImages = $eventImages['Athletics Meet'];
                        break;
                    case 'workshop':
                        $matchingImages = $eventImages['Web Development Workshop'];
                        break;
                    case 'seminar':
                        $matchingImages = $eventImages['Entrepreneurship Seminar'];
                        break;
                    case 'competition':
                        $matchingImages = $eventImages['Debate Competition'];
                        break;
                    case 'annual':
                        $matchingImages = $eventImages['Annual Day'];
                        break;
                    default:
                        $matchingImages = [
                            'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=800&h=600&fit=crop',
                            'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&h=600&fit=crop',
                            'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=600&fit=crop'
                        ];
                }
            }
            
            // Add 2-3 images per event
            foreach (array_slice($matchingImages, 0, 3) as $index => $imageUrl) {
                $fileName = strtolower(str_replace(' ', '_', $event->title)) . '_' . ($index + 1) . '.jpg';
                $filePath = 'events/' . $event->id . '/' . $fileName;

                MediaGallery::create([
                    'event_id' => $event->id,
                    'uploaded_by' => $uploader->id,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_url' => $imageUrl,
                    'file_type' => 'image/jpeg',
                    'mime_type' => 'image/jpeg',
                    'file_size' => rand(500000, 2000000), // Random file size
                    'caption' => $event->title . ' - Image ' . ($index + 1),
                    'description' => 'Official photo from ' . $event->title . ' event showcasing the highlights and memorable moments.',
                    'status' => 'approved',
                    'is_featured' => $index === 0, // Make first image featured
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Event-specific media gallery seeded successfully!');
    }
}
