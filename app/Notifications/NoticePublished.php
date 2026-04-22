<?php
namespace App\Notifications;

use App\Models\Notice;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NoticePublished extends Notification
{
    public function __construct(private Notice $notice) {}

    public function via($notifiable): array {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage {
        return (new MailMessage)
            ->subject('Your notice has been published')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your notice \"{$this->notice->title}\" has been approved and published.")
            ->action('View Notice', route('notices.show', $this->notice))
            ->line('Thank you for using the College Notice Board.');
    }

    public function toArray($notifiable): array {
        return [
            'notice_id' => $this->notice->id,
            'title'     => $this->notice->title,
            'message'   => 'Your notice has been published.',
        ];
    }
}
