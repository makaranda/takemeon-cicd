<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guard = 'admin';
    protected $fillable = [
        'name',
        'email',
        'username',
        'role',
        'slug',
        'status',
        'phone',
        'otp',
        'otp_expires_at',
        'password',
        'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'attributes' => 'array',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function socialLinks()
    {
        return $this->hasOne(UserSocialLink::class);
    }

    public function expectingArea()
    {
        return $this->hasOne(UserExpectingArea::class);
    }

    public function userEducation()
    {
        return $this->hasOne(UserEducation::class);
    }
    public function schoolLevel()
    {
        return $this->hasOne(UserSchoolLevel::class);
    }
    public function professionalDetail()
    {
        return $this->hasOne(UserProfessionalDetail::class);
    }

    public function pastEmployments()
    {
        return $this->hasMany(UserPastEmployment::class);
    }
    public function latestPastEmployment()
    {
        return $this->hasOne(UserPastEmployment::class)->latestOfMany();
    }

    public function detail()
    {
        return $this->hasOne(UserDetail::class);
    }
    public function trainingBookings()
    {
        return $this->hasMany(TrainingBooking::class);
    }
}
