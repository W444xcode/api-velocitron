<?php

namespace App\Services\People\Agent;

use App\{
    Traits\ApiResponse,
    Repositories\People\Agent\AgentRepositoryInterface
};

use Illuminate\{
    Http\Request,
    Support\Facades\Validator
};

use Throwable;

class AgentService
{
    use ApiResponse;

    public function __construct(protected AgentRepositoryInterface $agentRepo) {}

    public function getReference()
    {
        $agents = $this->agentRepo->getReference(request()); 

        if ($agents->isEmpty()) {
            return $this->successResponse([
                'message' => 'Referensi Kode tidak ditemukan 😞'
            ]);
        }

        return $this->successResponse([
            'message' => 'Referensi Kode ditemukan ✅',
        ]);
    }

}
