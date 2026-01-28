<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEventRegistration extends Notification
{
    use Queueable;

    protected $registration;
    protected $event;
    protected $type;

    /**
     * Create a new notification instance.
     */
    public function __construct($registration, $event, $type)
    {
        $this->registration = $registration;
        $this->event = $event;
        $this->type = $type; // 'participant', 'exhibitor', 'sponsor', 'session'
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = "New {$this->type} Registration";
        $message = "A new {$this->type} has registered for the " . $this->event->title . " event.";
        $url = url('/event-registration/' . $this->event->slug);

        return (new MailMessage)
            ->subject($subject)
            ->markdown('mail.event.registration', [
                'url' => $url,
                'type' => $this->type,
                'message' => $message,
                'event' => $this->event,
                'registration' => $this->registration,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }

    /**
     * Get the database representation of the notification.
     */
    public function toDatabase($notifiable)
    {
        return [
            'registration_id' => $this->registration->id,
            'user_id' => $this->registration->user_id,
            'event' => $this->event,
            'registration' => $this->registration,
            'message' => "New {$this->type} registration received.",
            'url' => url('/admin/registrations/' . $this->registration->id),
        ];
    }
}
