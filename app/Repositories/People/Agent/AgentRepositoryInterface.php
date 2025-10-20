<?php

namespace App\Repositories\People\Agent;

use Illuminate\Http\Request;

interface AgentRepositoryInterface
{
    public function getReference(Request $req);
}
