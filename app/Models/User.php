<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Application;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin()
    {
        return $this->role_id == 1;
    }

    public function isSeeker()
    {
        return $this->role_id == 2;
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function contact()
    {
        return $this->hasMany(ContactMessage::class);
    }

    // Add this to $fillable array:
    protected $fillable = [
        'name',
        'email',
        'password',
        'date_of_birth',
        'profile',
        'phone',
        'role_id'
    ];
}
