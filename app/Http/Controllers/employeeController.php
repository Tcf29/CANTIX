<?php

namespace App\Http\Controllers;

use App\Http\Requests\updateUserRequest;
use App\Http\Requests\usersRequest;
use App\Models\service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class employeeController extends Controller
{
    public function allEmployee(){
        try {
          $users=User::with("service")->get();
            return view("admin.Employe.all-employee",["employees"=>$users]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
        
    }
     
   public function createEmployee(){
       try {
            return view("admin.Employe.create-edit",["services"=>service::all(),"employee"=>new User()]);
        } catch (\Exception $e) {
            return view("errors.500");
        }      
   }
   public function storeEmployee(usersRequest $request){
        try {
            $user=[
        "name"=>strtoupper($request->validated("name")),
        "surname"=>strtoupper($request->validated("surname")),
        "email"=>strtolower($request->validated("email")),
        "password"=>Hash::make($request->validated("password")),
        "status"=>"ACTIF",
        "role"=>strtoupper($request->validated("role")),
        "id_service"=>(int)$request->validated("service")
        ];
    //    dd($user);
       User::create($user);
       return to_route("create-employee")->with("success","L'utilisateur à étè créer avec succcéss.");
        } catch (\Exception $e) {
            return view("errors.500");
        }  
       
   } 
   public function editEmployee(User $employee){
      try {
            return view("admin.Employe.create-edit",["services"=>service::all(),"employee"=>$employee]);
        } catch (\Exception $e) {
            return view("errors.500");
        }    
   }
   
   public function saveEmployee(updateUserRequest $request,User $employee){
    try {
        $user=[
        "name"=> strtoupper($request->validated("name")),
        "surname"=> strtoupper($request->validated("surname")),
        "role"=>strtoupper($request->validated("role")),
        "id_service"=>(int)$request->validated("service")
        ];
    //    dd($user);
        $employee->update($user);
            return to_route("edit-employee",["employee"=>$employee->id])->with("success","L'utilisateur à étè mis à jour  avec succéss.");
        } catch (\Exception $e) {
            return view("errors.500");
        }
   } 

//    public function deleteEmployee(User $employee){
//        $employee->status="INACTIF";
//        return to_route("all-employee")->with("success","Le compte de l'utilisateur".$employee->name." ".$employee->surname." à étè desactivé avec succéss.");
//    }
}
