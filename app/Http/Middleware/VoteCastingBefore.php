<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\VoteCast;

class VoteCastingBefore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::guard('voter')->check()){
            $data = Auth::guard('voter')->user();
            $v = VoteCast::where('Epic_Id', '=', $data->Epic_Id)->first();
            if($v->Authenticate === 'YES' && $v->Vote_Attempt < 4 && $v->Vote_Cast === 'NO'){
                $v->Vote_Attempt = $v->Vote_Attempt + 1;
                $v->save();
                return $next($request);           
            }
            else{
                return redirect()->route('log_voter');
            }
        }
        else{
            return redirect()->route('log_voter');
        }
    }
}
