<?php

namespace App\Models\People\Member;

use App\{
    Models\User,
    Models\Region\Region
};

use Illuminate\{
    Database\Eloquent\Model
};

class Member extends Model
{
    const PROGRAM_REGULAR = 1;
    const PROGRAM_PRIVTE  = 2;
    const INTLEARN_BASIC  = 1;
    const INTLEARN_GAME   = 2;
    const INTLEARN_WEB    = 3;
    protected $table      = 'members';
    protected $primaryKey = 'memberId';
    public $incrementing  = true;
    protected $keyType    = 'int';

    protected $fillable = [
        'user_id','region_id','memberCode','referenceCode','name',
        'age','program','intLearning','gender','birth_date',
        'birth_place','religion','address','phone','registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'birth_date' => 'date',
    ];
    
    public static function generateMemberCode(int $regionId): string
    {
        $region = Region::findOrFail($regionId);

        $lastMember = self::where('region_id', $regionId)
            ->orderByDesc('memberId')
            ->first();

        $nextNumber = $lastMember
            ? ((int) substr($lastMember->memberCode, -4)) + 1
            : 1;

        return sprintf("%s-%04d", $region->code, $nextNumber);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id', 'regionId');
    }
}
