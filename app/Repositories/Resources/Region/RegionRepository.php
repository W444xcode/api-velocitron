<?php

namespace App\Repositories\Resources\Region;

use App\{    
    Repositories\Resources\Region\RegionRepositoryInterface,
    Traits\DbTransaction,
    Models\Region\Region,
    Models\History\ActivityLog\ActivityLog
};

use Illuminate\{
    Http\Request
};

class RegionRepository implements RegionRepositoryInterface
{
    use DbTransaction;

    public function getAll()
    {
        return Region::get();
    }

    public function getCountMember()
    {
        return Region::withCount('member') 
            ->get()
            ->map(function ($region) {
                return [
                    'code' => $region->code,
                    'name' => "{$region->name}", 
                    'member_count' => $region->member_count
                ];
            });
    }

    public function find($id)
    {
        return Region::findOrFail($id);
    }

    public function store(Request $req)
    {
        return $this->runInTransaction(function () use ($req) {
            $region = Region::create([
                'code'   => $req->input('code'),
                'name'   => $req->input('name'),
            ]);

            $region->logActivity(
                ActivityLog::ACTION_CREATE,
                "Data Wilayah {$region->name} Ditambahkan"
            );

            return $region;
        });
    }

    public function update(Request $req, $id)
    {
        $region = Region::findOrFail($id);
        $region->update($req->only(['code','name']));

        $region->logActivity(
            ActivityLog::ACTION_UPDATE,
            "Data Wilayah {$region->name} Diperbarui"
        );

        return $region;
    }

    public function delete($id)
    {
        $region = Region::findOrFail($id);
        $region->delete();

        $region->logActivity(
            ActivityLog::ACTION_DELETE,
            "Data Wilayah {$region->name} Dihapus"
        );

        return $region;
    }
}
