<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Generate ICS file for event
     */
    public function generateIcs(Event $event)
    {
        $icsContent = $this->createIcsContent($event);

        $filename = 'event-' . $event->id . '-' . \Str::slug($event->title) . '.ics';

        return response($icsContent, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }

    /**
     * Generate calendar URLs for different providers
     */
    public function getCalendarUrls(Event $event)
    {
        if (!$event->event_date) {
            return response()->json([
                'error' => 'Event date is required for calendar integration'
            ], 400);
        }

        $startDate = $event->event_date->format('Ymd\THis\Z');
        $endDate = $event->event_date->copy()->addHours(2)->format('Ymd\THis\Z'); // Default 2 hours duration

        $title = urlencode($event->title);
        $description = urlencode(strip_tags($event->description));
        $location = urlencode($event->venue ?? '');

        $urls = [
            'google' => "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$startDate}/{$endDate}&details={$description}&location={$location}",
            'outlook' => "https://outlook.live.com/calendar/0/deeplink/compose?subject={$title}&startdt={$startDate}&enddt={$endDate}&body={$description}&location={$location}",
            'yahoo' => "https://calendar.yahoo.com/?v=60&view=d&type=20&title={$title}&st={$startDate}&dur=0200&desc={$description}&in_loc={$location}",
            'ics' => route('calendar.ics', $event->id),
        ];

        return response()->json($urls);
    }

    /**
     * Create ICS file content
     */
    private function createIcsContent(Event $event)
    {
        if (!$event->event_date) {
            throw new \Exception('Event date is required for calendar integration');
        }

        $startDate = $event->event_date->utc()->format('Ymd\THis\Z');
        $endDate = $event->event_date->copy()->addHours(2)->utc()->format('Ymd\THis\Z');
        $createdDate = $event->created_at->utc()->format('Ymd\THis\Z');
        $modifiedDate = $event->updated_at->utc()->format('Ymd\THis\Z');

        $title = $this->escapeIcsText($event->title);
        $description = $this->escapeIcsText(strip_tags($event->description));
        $location = $this->escapeIcsText($event->venue ?? '');
        $organizer = $this->escapeIcsText($event->organizer->name ?? '');
        $organizerEmail = $event->organizer->email ?? '';

        $uid = 'event-' . $event->id . '@eventsphere.com';
        $url = route('events.show', $event->id);

        $ics = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//EventSphere//Event Calendar//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:' . $uid,
            'DTSTART:' . $startDate,
            'DTEND:' . $endDate,
            'DTSTAMP:' . $createdDate,
            'CREATED:' . $createdDate,
            'LAST-MODIFIED:' . $modifiedDate,
            'SUMMARY:' . $title,
            'DESCRIPTION:' . $description,
            'LOCATION:' . $location,
            'ORGANIZER;CN=' . $organizer . ':MAILTO:' . $organizerEmail,
            'URL:' . $url,
            'STATUS:CONFIRMED',
            'SEQUENCE:0',
            'END:VEVENT',
            'END:VCALENDAR'
        ];

        return implode("\r\n", $ics);
    }

    /**
     * Escape text for ICS format
     */
    private function escapeIcsText($text)
    {
        $text = str_replace(['\\', ';', ',', "\n", "\r"], ['\\\\', '\\;', '\\,', '\\n', ''], $text);
        return $text;
    }

    /**
     * Show calendar integration page
     */
    public function show(Event $event)
    {
        $calendarUrls = [
            'google' => $this->getGoogleCalendarUrl($event),
            'outlook' => $this->getOutlookCalendarUrl($event),
            'yahoo' => $this->getYahooCalendarUrl($event),
            'ics' => route('calendar.ics', $event->id),
        ];

        return view('calendar.show', compact('event', 'calendarUrls'));
    }

    /**
     * Get Google Calendar URL
     */
    private function getGoogleCalendarUrl(Event $event)
    {
        if (!$event->event_date) {
            return '#';
        }

        $startDate = $event->event_date->format('Ymd\THis\Z');
        $endDate = $event->event_date->copy()->addHours(2)->format('Ymd\THis\Z');

        $params = [
            'action' => 'TEMPLATE',
            'text' => $event->title,
            'dates' => $startDate . '/' . $endDate,
            'details' => strip_tags($event->description),
            'location' => $event->venue ?? '',
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    /**
     * Get Outlook Calendar URL
     */
    private function getOutlookCalendarUrl(Event $event)
    {
        if (!$event->event_date) {
            return '#';
        }

        $startDate = $event->event_date->format('Y-m-d\TH:i:s');
        $endDate = $event->event_date->copy()->addHours(2)->format('Y-m-d\TH:i:s');

        $params = [
            'subject' => $event->title,
            'startdt' => $startDate,
            'enddt' => $endDate,
            'body' => strip_tags($event->description),
            'location' => $event->venue ?? '',
        ];

        return 'https://outlook.live.com/calendar/0/deeplink/compose?' . http_build_query($params);
    }

    /**
     * Get Yahoo Calendar URL
     */
    private function getYahooCalendarUrl(Event $event)
    {
        if (!$event->event_date) {
            return '#';
        }

        $startDate = $event->event_date->format('Ymd\THis\Z');

        $params = [
            'v' => '60',
            'view' => 'd',
            'type' => '20',
            'title' => $event->title,
            'st' => $startDate,
            'dur' => '0200', // 2 hours
            'desc' => strip_tags($event->description),
            'in_loc' => $event->venue ?? '',
        ];

        return 'https://calendar.yahoo.com/?' . http_build_query($params);
    }
}
