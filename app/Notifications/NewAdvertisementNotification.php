<?php

namespace App\Notifications;

use App\Models\Advertisement;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAdvertisementNotification extends Notification
{
    use Queueable;

    public $advertisement;

    /**
     * Create a new notification instance.
     */
    public function __construct(Advertisement $advertisement)
    {
        $this->advertisement = $advertisement;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('A new advertisement has been posted.')
                    ->action('View Ad', url('/ads/' . $this->advertisement->id))
                    ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'advertisement_id' => $this->advertisement->id,
            'title' => $this->advertisement->title,
            'user_name' => $this->advertisement->user->name,
            'message' => 'New ad posted by ' . $this->advertisement->user->name,
        ];
    }
}
