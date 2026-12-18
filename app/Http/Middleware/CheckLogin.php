<?php

namespace App\Http\Middleware;

use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        $userId = Session::get('user_id');

        if (!$userId || !Users::whereKey($userId)->exists()) {
            Session::forget(['user_id', 'user_name', 'user_role']);
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Please login first.'], 401);
            }
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $response = $next($request);

       
        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');
    }
}
