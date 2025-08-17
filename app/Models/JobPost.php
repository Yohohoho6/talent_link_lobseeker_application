<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    public function company() {
        return $this -> belongsTo(Company::class);
    }

    public function category() {
        return $this -> belongsTo(Category::class);
    }

    public function applications() {    
        return $this -> hasMany(Application::class);
    }
    

    protected $fillable = [
        'company_id', 'title', 'description',
        'location', 'salary_range', 'category_id', 'is_active'
    ];
}
