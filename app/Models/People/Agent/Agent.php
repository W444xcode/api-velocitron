<?php

namespace App\Models\People\Agent;

use App\{
    Models\Region\Region,
    Models\User
};

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $table      = 'agents';
    protected $primaryKey = 'agentId';
    public $incrementing  = true;
    protected $keyType    = 'int';
    protected $fillable   = [
        'user_id','region_id','agentCode','name','gender','birth_date', 
        'institution','target','experienceProm','birth_place','religion','address','phone',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
    
    public static function generateAgentCode(int $regionId): string
    {
        $region = Region::findOrFail($regionId);

        $lastAgent = self::where('region_id', $regionId)
            ->orderByDesc('agentId')
            ->first();

        $nextNumber = $lastAgent
            ? ((int) substr($lastAgent->agentCode, -4)) + 1
            : 1;

        $regionCode = strtoupper(substr($region->code, 0, 2)) . chr(rand(65, 90)); 

        return sprintf("%s-%04d", $regionCode, $nextNumber);
    }


    public function user(){return $this->belongsTo(User::class);}
    public function region(){return $this->belongsTo(Region::class, 'region_id', 'regionId');}
}
