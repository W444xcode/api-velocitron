<?php

namespace App\Repositories\Resources\Region;

use Illuminate\Http\Request;

interface RegionRepositoryInterface
{
    public function getAll();
    public function getCountMember();
    public function find($id);
    public function store(Request $req);
    public function update(Request $req, $id);
    public function delete($id);
}
