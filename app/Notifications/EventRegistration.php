<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EventRegistration extends Notification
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
        // return ['database'];
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = "Registration Confirmation";
        // $message = "You have successfully registered for the " . $this->event->title . " event. ";
        $message = "Thank you for registering for our event (". $this->event->title ."). We look forward to seeing you!";
        $url = url('/event-registration/' . $this->event->slug);

        return (new MailMessage)
            // ->greeting('Hello ' . $this->registration->first_name . '!')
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
            'registration_id' => $this->registration->id,
            // 'user_id' => $this->registration->user_id,
            'event' => $this->event,
            'registration' => $this->registration,
            'message' => "Event registration for {$this->event->title} was successful.",
            'url' => url('/event-registration/' . $this->event->slug),
        ];
    }

    /**
     * Get the database representation of the notification.
     */
    // public function toDatabase($notifiable)
    // {
    //     return [
    //         'registration_id' => $this->registration->id,
    //         // 'user_id' => $this->registration->user_id,
    //         'event' => $this->event,
    //         'registration' => $this->registration,
    //         'message' => "Event registration for {$this->event->title} was successful.",
    //         'url' => url('/event-registration/' . $this->event->slug),
    //     ];
    // }
}
