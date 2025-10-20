<?php

namespace App\Services\Auth;

use App\{
    Repositories\Auth\AuthRepositoryInterface,
    Traits\ApiResponse
};

use Illuminate\{
    Http\Request,
    Support\Facades\Validator
};

use Throwable;

class AuthService
{
    use ApiResponse;
    public function __construct(protected AuthRepositoryInterface $authRepo){}

    public function register(Request $req)
    {
        $validator = Validator::make($req->all(), [

            'region_id'     => 'required|exists:regions,regionId',
            'email'         => 'required|string|unique:users,email',
            'referenceCode' => 'nullable|string|max:20',
            'name'          => 'required|string|max:75',
            'age'           => 'required|integer',
            'phone'         => 'required|string|max:20|regex:/^\+?[0-9]+$/|unique:members,phone',
            'program'       => 'required|integer',
            'intLearning'   => 'nullable|integer', 
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors(), 422);
        }

        try {
            $member = $this->authRepo->register($req);
            return $this->successResponse(['member' => $member], 'Register successfully');
        } catch (Throwable $e) {
            return $this->errorMessage('Failed to create member: ' . $e->getMessage(), 500);
        }
    }

    public function registerAgent(Request $req)
    {
        $validator = Validator::make($req->all(), [

            'region_id'      => 'required|exists:regions,regionId',
            'email'          => 'required|string|unique:users,email',
            'name'           => 'required|string|max:75',
            'institution'    => 'required|string|max:75',
            'phone'          => 'required|string|max:20|regex:/^\+?[0-9]+$/|unique:members,phone',
            'experienceProm' => 'nullable|string|max:75',
            'target'         => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors(), 422);
        }

        try {
            $agent = $this->authRepo->registerAgent($req);
            return $this->successResponse(['agent' => $agent], 'Register successfully');
        } catch (Throwable $e) {
            return $this->errorMessage('Failed to create agent: ' . $e->getMessage(), 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $login = $this->authRepo->login($request);

        if (!$login) {
            return $this->errorMessage('Invalid credentials', 401);
        }

        return $this->successResponse([
            'user'  => $login['user'],
            'token' => $login['token'],
        ], 'Login successful');
    }

    public function logout()
    {
        $this->authRepo->logout();
        return $this->successResponse([], 'Logout successful');
    }
}
