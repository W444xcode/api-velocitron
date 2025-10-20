<?php

namespace App\Http\Controllers\API\People\Agent;

use App\{
    Http\Controllers\Controller,
    Services\People\Agent\AgentService
};

use Illuminate\{
    Http\Request
};


class AgentC extends Controller
{
    public function __construct(protected AgentService $service) {}

    public function getReference() { return $this->service->getReference(); }
}
