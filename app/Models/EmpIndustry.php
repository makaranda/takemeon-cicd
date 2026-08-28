<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpIndustry extends Model
{
    use HasFactory;
    protected $table = 'emp_industries';

    protected $fillable = [
        'name',
        'slug',
        'order',
        'status',
    ];

    public function designations()
    {
        return $this->hasMany(EmpDesignation::class, 'industry_id');
    }   
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
    public function candidates()
    {
        return $this->hasMany(UserExpectingArea::class, 'job_industry','slug');
    }
    
    public function activeCandidates()
    {
        return $this->hasMany(
            UserExpectingArea::class,
            'job_industry',
            'slug'
        )->whereHas('user', function ($query) {
            $query->where('role', 'candidate')
                ->where('active', 1)
                ->where('status', 1);
        });
    }
    
}
