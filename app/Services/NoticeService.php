<?php
namespace App\Services;

use App\Models\{Notice, User};
use App\Notifications\{NoticePublished, NoticeRejected};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};

class NoticeService
{
    public function create(array $data, User $user): Notice
    {
        return DB::transaction(function () use ($data, $user) {
            $notice = Notice::create([
                'user_id'     => $user->id,
                'category_id' => $data['category_id'],
                'title'       => $data['title'],
                'body'        => $data['body'],
                'expires_at'  => $data['expires_at'] ?? null,
                'is_pinned'   => $data['is_pinned'] ?? false,
                'status'      => 'published',
                'published_at'=> now(),
            ]);

            $this->handleAttachments($notice, $data['attachments'] ?? []);

            return $notice;
        });
    }

    public function approve(Notice $notice, User $admin): void
    {
        $notice->update([
            'status'       => 'published',
            'published_at' => now(),
            'rejection_reason' => null,
        ]);

        // Notify the faculty member
        $notice->user->notify(new NoticePublished($notice));
    }

    public function reject(Notice $notice, string $reason): void
    {
        $notice->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
        ]);

        $notice->user->notify(new NoticeRejected($notice, $reason));
    }

    public function expireOldNotices(): int
    {
        return Notice::published()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);
    }

    public function handleAttachments(Notice $notice, array $files): void
    {
        foreach ($files as $file) {
            $stored = $file->store('attachments/' . $notice->id, 'public');
            $notice->attachments()->create([
                'original_name' => $file->getClientOriginalName(),
                'stored_name'   => $file->hashName(),
                'path'          => $stored,
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
            ]);
        }
    }
}
