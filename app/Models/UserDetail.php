<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    use HasFactory;
    protected $table = 'user_details';
    protected $fillable = ['user_id', 'mobile', 'phone', 'state', 'city', 'address','dob','nic','sex','profile_img','deposit_receipt'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function city()
    {
        return $this->belongsTo(DistrictCity::class, 'city');
    }
    public function cities()
    {
        return $this->belongsTo(DistrictCity::class, 'city');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'state');
    }
}
