<?php

namespace App\Repositories\Auth;

use Illuminate\{
    Support\Facades\Auth,
    Support\Facades\Hash,
    Http\Request,
};

use App\{
    Models\User,
    Traits\DbTransaction,
    Models\People\Member\Member
};
use App\Models\People\Agent\Agent;

class AuthRepository implements AuthRepositoryInterface
{
    use DbTransaction;
    
    public function register(Request $req)
    {
        return $this->runInTransaction(function () use ($req) {
            $defaultPassword = 'memberVeloIsthebest516';
            $user            = User::create([
                'email'    => $req->input('email'),
                'password' => Hash::make($defaultPassword),
            ]);

            $member = Member::create([
                'user_id'        => $user->id,
                'referenceCode'  => $req->input('referenceCode'),
                'region_id'      => $req->input('region_id'),
                'memberCode'     => Member::generateMemberCode($req->input('region_id')),
                'name'           => $req->input('name'),
                'age'            => $req->input('age'),
                'phone'          => $req->input('phone'),
                'program'        => $req->input('program'),
                'intLearning'    => $req->input('intLearning'),
            ]);

            $user->assignRole('member');
            return $member->load('user');
        });
    }

    public function registerAgent(Request $req){
        return $this->runInTransaction(function () use ($req) {
            $defaultPassword = 'agentVeloIsthebest516';
            $user            = User::create([
                'email'    => $req->input('email'),
                'password' => Hash::make($defaultPassword),
            ]);

            $agent = Agent::create([
                'user_id'        => $user->id,
                'region_id'      => $req->input('region_id'),
                'agentCode'      => Agent::generateAgentCode($req->input('region_id')),
                'name'           => $req->input('name'),
                'institution'    => $req->input('institution'),
                'phone'          => $req->input('phone'),
                'experienceProm' => $req->input('experienceProm'),
                'target'         => $req->input('target'),
            ]);

            $user->assignRole('agent');
            return $agent->load('user');
        });
    }

    public function login(Request $req)
    {
        $user = User::where('email', $req->email)->first();

        if (!$user || !Hash::check($req->password, $user->password)) {
            return null;
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        $user->update([
            'last_login_ip'     => $req->ip(),
            'last_login_device' => $req->header('User-Agent'),
            'last_active_at'    => now(),
        ]);

        $user->load(['admin', 'employee', 'member']);
        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    public function logout()
    {
        if ($user = Auth::user()) {
            $user->currentAccessToken()?->delete();
            $user->update([
                'last_active_at' => null,
            ]);
        }
        return true;
    }
}
