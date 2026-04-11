<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header("Authorization");
        $authenticate = true;

        // jika tidak ada token atau tidak ada header dengan nama authorization
        if (!$token) {
            $authenticate = false;
        }

        // cek token di db, apakah ada atau tidak
        $user = User::where('token', $token)->first();
        if (!$user) {
            $authenticate = false;
        } else {
            // ini mempermudah dalam mengetahui user mana yang sedang login
            // seperti login session
            Auth::login($user);
        }

        if ($authenticate) {
            return $next($request);
        } else {
            return response()->json([
                "errors" => [
                    "message" => [
                        "unauthorized"
                    ]
                ]
            ])->setStatusCode(401);
        }

    }
}
