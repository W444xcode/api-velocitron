<?php

namespace App\Repositories\People\Agent;

use App\{    
    Traits\DbTransaction,
    Models\Region\Region,
};
use App\Models\People\Agent\Agent;
use Illuminate\{
    Http\Request
};

class AgentRepository implements AgentRepositoryInterface
{
    use DbTransaction;

    public function getReference(Request $req)
    {
        $referenceCode = $req->input('referenceCode'); 

        $query = Agent::query();

        if ($referenceCode) {
            $query->where('agentCode', 'like', "%{$referenceCode}%");
        }

        return $query->get();
    }
}
