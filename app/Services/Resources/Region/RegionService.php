<?php

namespace App\Services\Resources\Region;

use App\{
    Traits\ApiResponse,
    Repositories\Resources\Region\RegionRepositoryInterface,
};

use Illuminate\{
    Http\Request,
    Support\Facades\Validator
};

use Throwable;

class RegionService
{
    use ApiResponse;

    public function __construct(protected RegionRepositoryInterface $regionRepo) {}

    public function index()
    {
        return $this->successResponse([
            'region' => $this->regionRepo->getAll()
        ]);
    }

    public function getCountMember()
    {
        return $this->successResponse([
            'region' => $this->regionRepo->getCountMember()
        ]);
    }

    public function show($id)
    {
        return $this->successResponse([
            'region' => $this->regionRepo->find($id)
        ]);
    }

    public function store(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'code'      => 'required|string|max:20',
            'name'      => 'required|string|max:75',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors(), 422);
        }

        try {
            $region = $this->regionRepo->store($req);
            return $this->successResponse(['region' => $region], 'Region created');
        } catch (Throwable $e) {
            return $this->errorMessage('Failed to create region: ' . $e->getMessage(), 500);
        }
    }

    public function update(Request $req, $id)
    {
        $validator = Validator::make($req->all(), [
            'code'      => 'sometimes|string|max:20',
            'name'      => 'sometimes|string|max:75',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors(), 422);
        }

        try {
            $region = $this->regionRepo->update($req, $id);
            return $this->successResponse(['region' => $region], 'Region updated');
        } catch (Throwable $e) {
            return $this->errorMessage('Failed to update region: ' . $e->getMessage(), 500);
        }
    }

    public function delete($id)
    {
        $this->regionRepo->delete($id);
        return $this->successResponse([], 'Region deleted');
    }
}
