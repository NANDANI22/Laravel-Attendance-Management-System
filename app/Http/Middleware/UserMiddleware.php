<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth :: check()){
        return redirect('/login')->with('error' , 'Please login first');
        }
        if(auth()->User()->role != 'User'){
            Auth::logout();
            return redirect('/login')->with('error' ,'you are not allow to access user page' );
        }
        return $next($request);
    }
}
