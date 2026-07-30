<?php

namespace App\Http\Controllers;

use App\Http\Requests\signinRequest;
use App\Http\Requests\signupRequest;
use App\Models\service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class authController extends Controller
{
    public function signUp(){
        try {
             $services=service::all();
        return view("authentification.signup",["services"=>$services]);
        } catch (\Exception $e) {
           return view("errors.500"); 
        }
    }
    public function register(signupRequest $request){
      try {
         $user=[
        "name"=>strtoupper($request->validated("name")),
        "surname"=>strtoupper($request->validated("surname")),
        "email"=>strtolower($request->validated("email")),
        "password"=>Hash::make($request->validated("password")),
        "status"=>"ACTIF",
        "role"=>"EMPLOYE",
        "id_service"=>(int)$request->validated("service")
        ];
    //    dd($user);
       User::create($user);
       return to_route("sign-up")->with("success","Votre compte à été créer avec succèss.Veuillez vous connectez maintenant.");
      } catch (\Exception $e) {
       return view("errors.500");
      }
    }
    public function signIn(){
        return view("authentification.login");
    }
    public function login(signinRequest $request){
        try {
         if(Auth::attempt($request->validated())){
            $request->session()->regenerate();
            if(auth()->user()->role != "EMPLOYE"){
                return to_route("dashboard");
            }else{
                return to_route("index");
            }
         }else{
            return back()->with("echec","Vos identifiants de connexion sont incorrectes")->onlyInput("email","password");
         }   
        } catch (\Exception $e) {
            return view("errors.500");
        }

    }
    public function profile(){
        return view("moncompte");
    }   

    public function erreur403(){
        return view("errors.403");
    }
    public function politique(){
        return view("politiques.privacy-policy");
    }
}
