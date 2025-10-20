<?php

namespace App\Models\Region;

use App\{
    Traits\ActivityLogs,
    Models\People\Member\Member,
    Models\People\Agent\Agent
};

use Illuminate\{
    Database\Eloquent\Model
};

class Region extends Model
{
    use ActivityLogs;
    protected $table      = 'regions';
    protected $primaryKey = 'regionId';
    protected $fillable    = [
        'code','name'
    ];

    public function member(){return $this->hasMany(Member::class, 'region_id', 'regionId');}
    public function agent(){return $this->hasMany(Agent::class, 'region_id', 'regionId');}
}
