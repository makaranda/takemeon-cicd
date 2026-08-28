<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $table = 'subscription_plans';
    
    protected $fillable = [
        'name',
        'type',
        'monthly_price',
        'quarterly_price',
        'yearly_price',
        'description',
        'status'
    ];
}
