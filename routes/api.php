<?php

use App\{
    Http\Controllers\API\Auth\AuthC,
    Http\Controllers\API\Resources\Region\RegionC
};
use App\Http\Controllers\API\People\Agent\AgentC;
use Illuminate\{
    Support\Facades\Route
};


Route::get('/region', [RegionC::class, 'index']);
Route::get('/getReference', [AgentC::class, 'getReference']);
Route::post('/login', [AuthC::class, 'login']);
Route::post('/register', [AuthC::class, 'register'])->middleware('throttle:register');
Route::post('/registerAgent', [AuthC::class, 'registerAgent'])->middleware('throttle:registerAgent');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthC::class, 'logout']);
    // Route::group(["prefix" => "/dashboard", "as" => "dashboard."], __DIR__ . "/api/dashboard/index.php");
    // Route::group(["prefix" => "/people", "as" => "people."], __DIR__ . "/api/people/index.php");
});
