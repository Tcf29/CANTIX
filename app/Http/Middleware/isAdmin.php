<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {     $user=auth()->user();
         if(isset($user)){
       if($user->role!="EMPLOYE"){
           return $next($request);
        }else{
            return redirect()->route("erreur-403");
        }
        }else{
            return redirect()->route("sign-in")->with("connect","Veuillez d'arbord vous connecté à votre compte");
        }  
    }
}
