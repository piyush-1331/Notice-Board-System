<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'color'];

    protected static function boot() {
        parent::boot();
        static::creating(fn($cat) => $cat->slug = Str::slug($cat->name));
    }

    public function notices() {
        return $this->hasMany(Notice::class);
    }
}
