<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\AuthManager;
use Illuminate\Auth\TokenGuard;

class ApiAuthenticate
{
    protected $auth;

    public function __construct(Request $request, AuthManager $auth)
    {
        $this->HeaderSecKey = 'Authorization';
        $this->auth = $auth;
    }

    public function handle($request, Closure $next, $guard = 'api')
    {
        if($this->auth->guard('api')->user())
        {
            return $next($request);
        }
        return response(['IsSuccess' => false,'Message' => 'Unauthorized','ErrorCode' => 401],401);
    }
}

