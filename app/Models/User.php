<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'student_code', 'phone', 'avatar', 'max_credits'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeCredits(): int
    {
        return $this->enrollments()
            ->where('status', 'enrolled')
            ->with('course')
            ->get()
            ->sum(fn ($e) => $e->course->credits);
    }
}
