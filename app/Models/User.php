<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Permissions\HasPermissionsTrait;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasPermissionsTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'account_number',
        'mobile',
        'is_profile_updated',
        'is_active',
        'signup_status'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function handle(Registered $event)
    {
        if ($event->user instanceof MustVerifyEmail && !$event->user->hasVerifiedEmail()) {
            $event->user->sendEmailVerificationNotification();
        }
    }



    public function businessName()
    {
        return $this->hasOne(BusinessInfo::class, 'user_id', 'id')->select('user_id', 'business_name', 'business_type', 'name', 'mobile', 'email', 'is_kyc_updated', 'pan_number','pincode');
    }


    public function serviceName()
    {
        return $this->hasMany(UserService::class, 'user_id', 'id')->select('user_id', 'service_id', 'web_value', 'api_value', 'is_api_enable', 'is_web_enable', 'is_active', 'transaction_amount');
    }


    public function userBankInfo()
    {
        return $this->hasMany(UserBankInfo::class, 'user_id', 'id');
    }

    public function aepsAgents()
    {
        return $this->hasMany(Agent::class, 'user_id', 'id');
    }
}
