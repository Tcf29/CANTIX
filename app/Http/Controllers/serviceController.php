<?php

namespace App\Http\Controllers;

use App\Http\Requests\serviceRequest;
use App\Models\service;
use Illuminate\Http\Request;

class serviceController extends Controller
{  
    public function allService(){
        try {
           $services=service::all();
          return view("admin.service.all-service",["services"=>$services]);  
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function createService(){
        try {
             return view("admin.service.create-edit",["service"=>new service()]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function storeService(serviceRequest $request){
         try {
             //code to store service in database
            service::create(["nom_service"=>strtoupper($request->validated("nom_service"))]);
            return to_route("create-service")->with("success","Le service à étè créer avec succès");
        } catch (\Exception $e) {
            return view("errors.500");
        }  
    }
    public function editService(service $service){ 
         try {
                return view("admin.service.create-edit",["service"=>$service]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function saveService(serviceRequest $request,service $service){
          try {
            $service->update(["nom_service"=>strtoupper($request->validated("nom_service"))]);
        return to_route("edit-service",["service"=>$service->id])->with("success","Le service à été modifier avec succés.");
        } catch (\Exception $e) {
            return view("errors.500");
        }
        // dd($request->validated("nom_service"));
    }
}
