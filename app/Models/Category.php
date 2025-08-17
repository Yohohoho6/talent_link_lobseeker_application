<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function JobPost() {
        return $this->hasMany(JobPost::class);
    }
    
    public function activeJobPosts() {
        return $this->hasMany(JobPost::class)->where('is_active', true);
    }
}
