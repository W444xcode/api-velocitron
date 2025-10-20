<?php

namespace App\Repositories\Auth;

use Illuminate\Http\Request;

interface AuthRepositoryInterface
{
    public function register(Request $req);
    public function registerAgent(Request $req);
    public function login(Request $req);
    public function logout();
}
