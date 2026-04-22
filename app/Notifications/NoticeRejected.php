<?php
namespace App\Notifications;

use App\Models\Notice;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NoticeRejected extends Notification
{
    public function __construct(private Notice $notice, private string $reason) {}

    public function via($notifiable): array {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage {
        return (new MailMessage)
            ->subject('Your notice was not approved')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your notice \"{$this->notice->title}\" has been rejected.")
            ->line("Reason: {$this->reason}")
            ->action('Update Notice', route('notices.edit', $this->notice))
            ->line('Please review the reason and update your notice if appropriate.');
    }

    public function toArray($notifiable): array {
        return [
            'notice_id' => $this->notice->id,
            'title'     => $this->notice->title,
            'message'   => "Your notice was rejected: {$this->reason}",
        ];
    }
}
