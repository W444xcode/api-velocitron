<?php

namespace App\Http\Controllers\API\Resources\Region;

use App\{
    Http\Controllers\Controller,
    Services\Resources\Region\RegionService
};

use Illuminate\{
    Http\Request
};


class RegionC extends Controller
{
    public function __construct(protected RegionService $service) {}

    public function index() { return $this->service->index(); }
    public function getCountMember() { return $this->service->getCountMember(); }
    public function show($id) { return $this->service->show($id); }
    public function store(Request $req) { return $this->service->store($req); }
    public function update(Request $req, $id) { return $this->service->update($req, $id); }
    public function delete($id) { return $this->service->delete($id); }
}
