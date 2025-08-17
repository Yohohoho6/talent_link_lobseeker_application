<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationStatus extends Model
{
    public function applications() {
        return $this -> hasMany(Application::class);
    }

    protected $fillable = ['name'];
}
