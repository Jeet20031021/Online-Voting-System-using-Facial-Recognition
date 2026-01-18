<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Voter;
use Illuminate\Support\Facades\Auth;

class AuthAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('voter')->check()){
            date_default_timezone_set('Asia/Kolkata');
            $data = Auth::guard('voter')->user();
            if($data->Voting_Date === date("Y-m-d")){
                return $next($request);
            }
            else{
                return redirect()->route('Vdash');
            }
        }
        else{
            return redirect()->route('log_voter');
        }
    }
}
