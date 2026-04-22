<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    protected $fillable = ['notice_id', 'original_name', 'stored_name', 'path', 'mime_type', 'size'];

    public function notice() {
        return $this->belongsTo(Notice::class);
    }

    public function url(): string {
        return Storage::url($this->path);
    }

    public function isImage(): bool {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isPdf(): bool {
        return $this->mime_type === 'application/pdf';
    }
}
