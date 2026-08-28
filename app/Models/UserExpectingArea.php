<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserExpectingArea extends Model
{
    use HasFactory;

    protected $table = 'user_expecting_areas';

    protected $fillable = [
        'user_id',
        'job_industry',
        'job_type',
        'job_role',
        'designation',
        'expected_salary',
    ];

    // protected $casts = [
    //     'expected_salary' => 'decimal:2',
    // ];

    /**
     * Relationship: Expecting area belongs to a user
     */
     
     public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }
    
    /*public function user()
    {
        return $this->belongsTo(User::class);
    }*/

    public function empIndustries()
    {
        return $this->belongsTo(EmpIndustry::class, 'job_industry', 'slug');
    }

    public function empDesignation()
    {
        return $this->belongsTo(EmpDesignation::class, 'designation', 'slug');
    }

    public function industry()
    {
        return $this->belongsTo(EmpIndustry::class, 'job_industry', 'slug');
    }

    public function categories(){
        return $this->belongsTo(EmpMainCategory::class, 'job_type', 'slug');
    }
}
