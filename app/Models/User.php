<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'department', 'employee_id'];

    protected $hidden = ['password', 'remember_token'];

    public function notices() {
        return $this->hasMany(Notice::class);
    }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isFaculty(): bool  { return $this->role === 'faculty'; }
    public function isStudent(): bool  { return $this->role === 'student'; }
}
