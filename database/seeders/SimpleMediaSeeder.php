<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SimpleMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing events
        $events = DB::table('events')->get();
        
        if ($events->isEmpty()) {
            $this->command->error('No events found. Please run EventSeeder first.');
            return;
        }

        // Get a user ID for uploads
        $uploaderId = DB::table('users')->where('role', 'organizer')->first()->id ?? 1;

        // Define title-specific images
        $titleImages = [
            'Annual Tech Fest' => [
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop'
            ],
            'Cultural Night' => [
                'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=600&fit=crop'
            ],
            'AI & ML Seminar' => [
                'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop'
            ],
            'Entrepreneurship Seminar' => [
                'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop'
            ],
            'Robotics Exhibition' => [
                'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop'
            ],
            'Web Development Workshop' => [
                'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop'
            ],
            'Athletics Meet' => [
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1544717297-fa95b6ee9643?w=800&h=600&fit=crop'
            ],
            'Inter-College Sports Meet' => [
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1544717297-fa95b6ee9643?w=800&h=600&fit=crop'
            ],
            'Cricket Tournament' => [
                'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop'
            ],
            'Music Festival Highlights' => [
                'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=800&h=600&fit=crop'
            ],
            'Debate Competition' => [
                'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop'
            ],
            'Art Exhibition Opening' => [
                'https://images.unsplash.com/photo-1578321272176-b7bbc0679853?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1541961017774-22349e4a1262?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800&h=600&fit=crop'
            ]
        ];

        // Category fallback images
        $categoryImages = [
            'cultural' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&h=600&fit=crop',
            'technical' => 'https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&h=600&fit=crop',
            'sports' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?w=800&h=600&fit=crop',
            'workshop' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop',
            'seminar' => 'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop',
            'annual' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800&h=600&fit=crop',
            'competition' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop'
        ];

        foreach ($events as $event) {
            // Check if this event already has media
            $existingMedia = DB::table('media_gallery')->where('event_id', $event->id)->count();
            
            if ($existingMedia > 0) {
                continue; // Skip if already has media
            }

            // Find matching images
            $images = [];
            foreach ($titleImages as $titleKeyword => $titleImageList) {
                if (stripos($event->title, $titleKeyword) !== false) {
                    $images = $titleImageList;
                    break;
                }
            }

            // If no title match, use category images
            if (empty($images)) {
                $categoryImage = $categoryImages[strtolower($event->category)] ?? $categoryImages['technical'];
                $images = [$categoryImage, $categoryImage, $categoryImage];
            }

            // Insert images for this event
            foreach (array_slice($images, 0, 3) as $index => $imageUrl) {
                $fileName = strtolower(str_replace([' ', '&', '-'], '_', $event->title)) . '_' . ($index + 1) . '.jpg';
                $filePath = 'events/' . $event->id . '/' . $fileName;

                DB::table('media_gallery')->insert([
                    'event_id' => $event->id,
                    'uploaded_by' => $uploaderId,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_url' => $imageUrl,
                    'file_type' => 'image/jpeg',
                    'mime_type' => 'image/jpeg',
                    'file_size' => rand(500000, 2000000),
                    'caption' => $event->title . ' - Image ' . ($index + 1),
                    'description' => 'Official photo from ' . $event->title . ' showcasing the event highlights.',
                    'status' => 'approved',
                    'is_featured' => $index === 0 ? 1 : 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Simple media gallery seeded successfully!');
    }
}
