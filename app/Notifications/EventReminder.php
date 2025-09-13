<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Event;

class EventReminder extends Notification
{
    use Queueable;

    protected $event;
    protected $reminderType; // '24h', '1h', etc.

    /**
     * Create a new notification instance.
     */
    public function __construct(Event $event, string $reminderType = '24h')
    {
        $this->event = $event;
        $this->reminderType = $reminderType;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $timeText = $this->reminderType === '24h' ? 'tomorrow' : 'in 1 hour';
        
        return (new MailMessage)
            ->subject('Event Reminder - ' . $this->event->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('This is a reminder that "' . $this->event->title . '" is happening ' . $timeText . '.')
            ->line('Event Date: ' . ($this->event->event_date ? $this->event->event_date->format('M d, Y') : 'TBD'))
            ->line('Event Time: ' . ($this->event->event_time ? \Carbon\Carbon::parse($this->event->event_time)->format('g:i A') : 'TBD'))
            ->line('Venue: ' . ($this->event->venue ?? 'TBD'))
            ->action('View Event Details', route('events.show', $this->event))
            ->line('Don\'t forget to bring your QR code for check-in!')
            ->line('See you at the event!');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        $timeText = $this->reminderType === '24h' ? 'tomorrow' : 'soon';
        
        return [
            'title' => 'Event Reminder',
            'message' => '"' . $this->event->title . '" is happening ' . $timeText . '. Don\'t miss it!',
            'event_id' => $this->event->id,
            'event_title' => $this->event->title,
            'reminder_type' => $this->reminderType,
            'action_url' => route('events.show', $this->event),
            'icon' => 'fas fa-bell',
            'color' => 'warning'
        ];
    }
}
