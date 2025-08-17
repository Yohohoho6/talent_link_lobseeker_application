<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use App\Models;

class Company extends Authenticatable
{

    use HasFactory, Notifiable, HasApiTokens;

    public function JobPosts()
    {
        return $this->hasMany(JobPost::class);
    }

    protected $fillable = [
        'name',
        'logo',
        'website',
        'description',
        'email',
        'password',
        'address',
        'api_token',
        'background_image',
        'verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'api_token',
    ];

    protected $casts = [
        'verified' => 'boolean', // Add this line
    ];

    public function getLogoUrlAttribute()
    {
        if ($this->logo && Storage::disk('public')->exists($this->logo)) {
            return asset('storage/' . $this->logo);
        }

        return asset('images/companylogos/default-company.png');
    }
}
