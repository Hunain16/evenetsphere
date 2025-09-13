<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class SocialShareController extends Controller
{
    /**
     * Get social media share URLs for an event
     */
    public function getShareUrls(Event $event)
    {
        $eventUrl = route('events.show', $event->id);
        $title = $event->title;
        $description = strip_tags($event->description);
        $hashtags = $this->generateHashtags($event);

        // Truncate description for social media
        $shortDescription = \Str::limit($description, 100);

        $shareUrls = [
            'facebook' => $this->getFacebookShareUrl($eventUrl, $title, $shortDescription),
            'twitter' => $this->getTwitterShareUrl($eventUrl, $title, $hashtags),
            'linkedin' => $this->getLinkedInShareUrl($eventUrl, $title, $shortDescription),
            'whatsapp' => $this->getWhatsAppShareUrl($eventUrl, $title),
            'telegram' => $this->getTelegramShareUrl($eventUrl, $title),
            'email' => $this->getEmailShareUrl($title, $shortDescription, $eventUrl),
        ];

        return response()->json($shareUrls);
    }

    /**
     * Generate share content for event
     */
    public function generateShareContent(Event $event)
    {
        $eventUrl = route('events.show', $event->id);
        $eventDate = $event->event_date->format('M j, Y \a\t g:i A');

        $content = [
            'title' => $event->title,
            'description' => strip_tags($event->description),
            'url' => $eventUrl,
            'hashtags' => $this->generateHashtags($event),
            'messages' => [
                'default' => "🎉 Join us for {$event->title}! 📅 {$eventDate} 📍 {$event->venue} Register now: {$eventUrl}",
                'twitter' => "🎉 Excited to share: {$event->title}! 📅 {$eventDate} 📍 {$event->venue} #EventSphere #Community",
                'linkedin' => "I'm pleased to share this upcoming event: {$event->title}. Join us on {$eventDate} at {$event->venue}. Registration details: {$eventUrl}",
                'whatsapp' => "Hey! Check out this amazing event: *{$event->title}* 🎉\n📅 {$eventDate}\n📍 {$event->venue}\n\nRegister here: {$eventUrl}",
                'email_subject' => "Don't miss: {$event->title} - {$eventDate}",
                'email_body' => "Hi there!\n\nI wanted to share this exciting event with you:\n\n{$event->title}\n{$eventDate}\n{$event->venue}\n\n{$event->description}\n\nRegister now: {$eventUrl}\n\nHope to see you there!",
            ]
        ];

        return response()->json($content);
    }

    /**
     * Get Facebook share URL
     */
    private function getFacebookShareUrl($url, $title, $description)
    {
        $params = [
            'u' => $url,
            'quote' => $title . ' - ' . $description,
        ];

        return 'https://www.facebook.com/sharer/sharer.php?' . http_build_query($params);
    }

    /**
     * Get Twitter share URL
     */
    private function getTwitterShareUrl($url, $title, $hashtags)
    {
        $text = $title . ' ' . implode(' ', $hashtags);

        $params = [
            'url' => $url,
            'text' => \Str::limit($text, 240), // Twitter character limit
            'via' => 'EventSphere',
        ];

        return 'https://twitter.com/intent/tweet?' . http_build_query($params);
    }

    /**
     * Get LinkedIn share URL
     */
    private function getLinkedInShareUrl($url, $title, $description)
    {
        $params = [
            'mini' => 'true',
            'url' => $url,
            'title' => $title,
            'summary' => $description,
            'source' => 'EventSphere',
        ];

        return 'https://www.linkedin.com/sharing/share-offsite/?' . http_build_query($params);
    }

    /**
     * Get WhatsApp share URL
     */
    private function getWhatsAppShareUrl($url, $title)
    {
        $text = "🎉 {$title} - Check out this amazing event! {$url}";

        $params = [
            'text' => $text,
        ];

        return 'https://wa.me/?' . http_build_query($params);
    }

    /**
     * Get Telegram share URL
     */
    private function getTelegramShareUrl($url, $title)
    {
        $text = "🎉 {$title}";

        $params = [
            'url' => $url,
            'text' => $text,
        ];

        return 'https://t.me/share/url?' . http_build_query($params);
    }

    /**
     * Get Email share URL
     */
    private function getEmailShareUrl($title, $description, $url)
    {
        $subject = "Don't miss: {$title}";
        $body = "Hi there!\n\nI wanted to share this exciting event with you:\n\n{$title}\n\n{$description}\n\nRegister now: {$url}\n\nHope to see you there!";

        $params = [
            'subject' => $subject,
            'body' => $body,
        ];

        return 'mailto:?' . http_build_query($params);
    }

    /**
     * Generate hashtags for event
     */
    private function generateHashtags(Event $event)
    {
        $hashtags = ['#EventSphere', '#Community'];

        // Add category-based hashtags
        if ($event->category) {
            $hashtags[] = '#' . \Str::studly($event->category);
        }

        // Add event type hashtags
        $eventWords = explode(' ', $event->title);
        foreach ($eventWords as $word) {
            if (strlen($word) > 4 && !in_array(strtolower($word), ['the', 'and', 'for', 'with', 'from'])) {
                $hashtags[] = '#' . \Str::studly($word);
                if (count($hashtags) >= 5) break; // Limit hashtags
            }
        }

        return array_unique($hashtags);
    }

    /**
     * Track social share
     */
    public function trackShare(Request $request, Event $event)
    {
        $request->validate([
            'platform' => 'required|in:facebook,twitter,linkedin,whatsapp,telegram,email',
        ]);

        // Log the share (you can create a shares table if needed)
        \Log::info('Event shared', [
            'event_id' => $event->id,
            'platform' => $request->platform,
            'user_id' => auth()->id(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['success' => true]);
    }
}
