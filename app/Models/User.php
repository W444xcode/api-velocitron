<?php

namespace App\Models;

use App\{
    Models\People\Member\Member,
    Models\People\Agent\Agent
};

use Illuminate\{
    Database\Eloquent\Factories\HasFactory,
    Foundation\Auth\User as Authenticatable,
    Notifications\Notifiable,
};

use Laravel\{
    Sanctum\HasApiTokens
};

use Spatie\{
    Permission\Traits\HasRoles
};

class   User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $fillable = [
        'email','password','last_login_ip', 
        'last_login_device', 'last_active_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $appends = ['role'];

    public function getRoleAttribute()
    {
        if ($this->admin) return 'admin';
        if ($this->agent) return 'agent';
        if ($this->member) return 'member';
        return 'unknown';
    }

    public function member(){return $this->hasMany(Member::class, 'user_id', 'id');}
    public function agent(){return $this->hasMany(Agent::class, 'user_id', 'id');}
}
