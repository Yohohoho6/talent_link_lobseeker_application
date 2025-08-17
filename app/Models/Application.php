<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\JobPost;
use App\Models\ApplicationStatus;

class Application extends Model
{
    
    public function user() {
        return $this -> belongsTo(User::class);
    }

    public function jobPost() {
        return $this -> belongsTo(JobPost::class);
    }

    public function status() {
        return $this -> belongsTo(ApplicationStatus::class);
    }

    protected $fillable = [
        'user_id', 'job_post_id', 'cv_form', 'description', 'status_id'
    ];
    const STATUS_PENDING = 1;
    const STATUS_UNDER_REVIEW = 2;
}
