<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'body',
        'status', 'rejection_reason', 'is_pinned', 'expires_at', 'published_at',
    ];

    protected $casts = [
        'is_pinned'    => 'boolean',
        'expires_at'   => 'datetime',
        'published_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────
    public function user()        { return $this->belongsTo(User::class); }
    public function category()    { return $this->belongsTo(Category::class); }
    public function attachments() { return $this->hasMany(Attachment::class); }

    // ── Scopes ─────────────────────────────────────
    public function scopePublished($q) {
        return $q->where('status', 'published')
                 ->where(fn($q) => $q->whereNull('expires_at')
                                     ->orWhere('expires_at', '>', now()));
    }

    public function scopePinned($q) {
        return $q->where('is_pinned', true);
    }

    // ── Helpers ────────────────────────────────────
    public function isExpired(): bool {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
