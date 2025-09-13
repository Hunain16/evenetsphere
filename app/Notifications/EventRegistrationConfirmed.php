<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Event;
use App\Models\Registration;

class EventRegistrationConfirmed extends Notification
{
    use Queueable;

    protected $event;
    protected $registration;

    /**
     * Create a new notification instance.
     */
    public function __construct(Event $event, Registration $registration)
    {
        $this->event = $event;
        $this->registration = $registration;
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
        return (new MailMessage)
            ->subject('Registration Confirmed - ' . $this->event->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your registration for "' . $this->event->title . '" has been confirmed.')
            ->line('Event Date: ' . ($this->event->event_date ? $this->event->event_date->format('M d, Y') : 'TBD'))
            ->line('Event Time: ' . ($this->event->event_time ? \Carbon\Carbon::parse($this->event->event_time)->format('g:i A') : 'TBD'))
            ->line('Venue: ' . ($this->event->venue ?? 'TBD'))
            ->action('View Event Details', route('events.show', $this->event))
            ->line('Please save your QR code for event check-in.')
            ->line('Thank you for registering with EventSphere!');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Registration Confirmed',
            'message' => 'Your registration for "' . $this->event->title . '" has been confirmed.',
            'event_id' => $this->event->id,
            'event_title' => $this->event->title,
            'registration_id' => $this->registration->id,
            'action_url' => route('events.show', $this->event),
            'icon' => 'fas fa-check-circle',
            'color' => 'success'
        ];
    }
}
