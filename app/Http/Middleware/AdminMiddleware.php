<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //check user log hai ya nahi  
    if(!Auth::check()){
        return redirect('/login')->with('error' , 'please login first');
    }
    if(auth() -> user() -> role !== 'Admin'){
     Auth::logout();
     return redirect('/login')->with('error' , 'You are not allow to access admin page');
    }
        return $next($request);
    }
}
