<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Announcement;

class SitemapController extends Controller
{
    /**
     * Show sitemap page
     */
    public function index()
    {
        $sitemapData = [
            'main_pages' => $this->getMainPages(),
            'events' => $this->getPublicEvents(),
            'announcements' => $this->getPublicAnnouncements(),
            'categories' => $this->getEventCategories(),
        ];

        return view('sitemap.index', compact('sitemapData'));
    }

    /**
     * Generate XML sitemap
     */
    public function xml()
    {
        $urls = collect();

        // Add main pages
        $mainPages = $this->getMainPages();
        foreach ($mainPages as $page) {
            $urls->push([
                'url' => $page['url'],
                'lastmod' => now()->toISOString(),
                'changefreq' => $page['changefreq'] ?? 'weekly',
                'priority' => $page['priority'] ?? '0.8',
            ]);
        }

        // Add events
        $events = Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->get();

        foreach ($events as $event) {
            $urls->push([
                'url' => route('events.show', $event->id),
                'lastmod' => $event->updated_at->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ]);
        }

        // Add announcements
        $announcements = Announcement::published()
            ->active()
            ->get();

        foreach ($announcements as $announcement) {
            $urls->push([
                'url' => route('announcements.show', $announcement->id),
                'lastmod' => $announcement->updated_at->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ]);
        }

        $xml = $this->generateSitemapXml($urls);

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }

    /**
     * Get main pages for sitemap
     */
    private function getMainPages()
    {
        return [
            [
                'title' => 'Home',
                'url' => route('home'),
                'description' => 'EventSphere - Community Event Management Platform',
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'title' => 'About Us',
                'url' => route('public.about'),
                'description' => 'Learn about EventSphere and our mission',
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'title' => 'Contact',
                'url' => route('public.contact'),
                'description' => 'Get in touch with the EventSphere team',
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            [
                'title' => 'Events',
                'url' => route('events.index'),
                'description' => 'Browse all upcoming events',
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
            [
                'title' => 'Announcements',
                'url' => route('announcements.index'),
                'description' => 'Latest announcements and updates',
                'changefreq' => 'weekly',
                'priority' => '0.6',
            ],
            [
                'title' => 'Login',
                'url' => route('login'),
                'description' => 'Sign in to your EventSphere account',
                'changefreq' => 'yearly',
                'priority' => '0.5',
            ],
            [
                'title' => 'Register',
                'url' => route('register'),
                'description' => 'Create a new EventSphere account',
                'changefreq' => 'yearly',
                'priority' => '0.5',
            ],
        ];
    }

    /**
     * Get public events for sitemap
     */
    private function getPublicEvents()
    {
        return Event::where('status', 'published')
            ->where('event_date', '>=', now())
            ->orderBy('event_date')
            ->limit(100) // Limit for performance
            ->get()
            ->map(function ($event) {
                return [
                    'title' => $event->title,
                    'url' => route('events.show', $event->id),
                    'description' => \Str::limit(strip_tags($event->description), 150),
                    'date' => $event->event_date->format('M j, Y'),
                    'venue' => $event->venue,
                    'category' => $event->category,
                ];
            });
    }

    /**
     * Get public announcements for sitemap
     */
    private function getPublicAnnouncements()
    {
        return Announcement::published()
            ->active()
            ->orderBy('published_at', 'desc')
            ->limit(50) // Limit for performance
            ->get()
            ->map(function ($announcement) {
                return [
                    'title' => $announcement->title,
                    'url' => route('announcements.show', $announcement->id),
                    'description' => \Str::limit(strip_tags($announcement->content), 150),
                    'date' => $announcement->published_at->format('M j, Y'),
                    'type' => $announcement->type,
                ];
            });
    }

    /**
     * Get event categories
     */
    private function getEventCategories()
    {
        return Event::where('status', 'published')
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->map(function ($category) {
                $count = Event::where('category', $category)
                    ->where('status', 'published')
                    ->where('event_date', '>=', now())
                    ->count();

                return [
                    'name' => $category,
                    'slug' => \Str::slug($category),
                    'count' => $count,
                    'url' => route('events.index', ['category' => $category]),
                ];
            })
            ->filter(function ($category) {
                return $category['count'] > 0;
            });
    }

    /**
     * Generate XML sitemap content
     */
    private function generateSitemapXml($urls)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . htmlspecialchars($url['url']) . '</loc>' . "\n";
            $xml .= '    <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
            $xml .= '    <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $url['priority'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Generate robots.txt
     */
    public function robots()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /dashboard/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /register\n";
        $content .= "\n";
        $content .= "Sitemap: " . route('sitemap.xml') . "\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
}
