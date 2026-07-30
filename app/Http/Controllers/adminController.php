<?php

namespace App\Http\Controllers;

use App\Http\Requests\profileUserRequest;
use App\Models\commande;
use App\Models\menu;
use App\Models\repas_jour;
use App\Models\service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class adminController extends Controller
{
    public function overview(){
        try {
            $meal= repas_jour::whereDate("created_at",today())->first();
        $stats=[
            "repas"=>repas_jour::all()->count(),
            "menus"=>menu::all()->count(),
            "users"=>User::all()->count(),
            "services"=>service::all()->count()
            ];
            if(!isset($meal->id)){
             $code="";
            }else{
            $code=$meal->code_reference;
            }      
           return view("admin.dashboard",["code"=>$code,"stats"=>$stats]);
         } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function consommationEmployee(){
         try {
                $commandes=commande::whereMonth("created_at",Carbon::now()->month)->where("status_commande","VALIDER")->get();
                $consommations=[];
                foreach($commandes as $commande){
                    if(key_exists($commande->id_employe,$consommations)){
                        $consommations["$commande->id_employe"]["plats"]+=1;
                    }else{
                    $consommations["$commande->id_employe"]=["commandeUser"=>$commande->employe,"plats"=>1];
                    }     
                }
                $years=commande::select(DB::raw('YEAR(created_at) as year'))->distinct()->orderBy("year","desc")->get();
                $months=commande::select(DB::raw('MONTH(created_at) as month'))->distinct()->orderBy("month","asc")->get()->map(function($month){
                return [
                    "numberMonth"=>$month->month,
                    "nameMonth"=>Carbon::create()->month($month->month)->locale("fr")->monthName
                ];  
                });
                $month=now()->month;
                $year=now()->year;
              // var_dump($year);
             return view("admin.consommation",["consommations"=>$consommations,"years"=>$years,"months"=>$months,"mois"=>$month,"annee"=>$year]);
           } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function consommationEmployeeRecherche(Request $request){
         try {
            $years=commande::select(DB::raw('YEAR(created_at) as year'))->distinct()->orderBy("year","desc")->get();
           $months=commande::select(DB::raw('MONTH(created_at) as month'))->distinct()->orderBy("month","asc")->get()->map(function($month){
           return [
            "numberMonth"=>$month->month,
            "nameMonth"=>Carbon::create()->month($month->month)->locale("fr")->monthName
           ];  
           });
        $query=$request->query();
        $requete=commande::query();
        if($month=$query["mois"]){
           $requete->whereMonth("created_at",$month); 
        }
         if($year=$query["annee"]){
             $requete->whereYear("created_at",$year);
            //    $plat->whereYear("created_at",$year);
         }
         
         $commandes=$requete->where("status_commande","VALIDER")->get();
        //  dd($commandes);
         $consommations=[];
         foreach($commandes as $commande){
            if(key_exists($commande->id_employe,$consommations)){
                $consommations["$commande->id_employe"]["plats"]+=1;
            }else{
               $consommations["$commande->id_employe"]=["commandeUser"=>$commande->employe,"plats"=>1];
            }     
         }
         $month=$query["mois"];
         $year=$query["annee"];

        return view("admin.consommation",["consommations"=>$consommations,"years"=>$years,"months"=>$months,"month"=>$month,"year"=>$year]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function profile(User $admin){
         try {
             return view("admin.moncompte",["user"=>$admin]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
     
    public function profileSave(profileUserRequest $request,User $admin){
          try {
               if(Hash::check($request->validated("password_ancien"),$admin->password)){
            $user=[
                    "name"=>strtoupper($request->validated("name")),
                    "surname"=>strtoupper($request->validated("surname")),
                    "email"=>strtolower($request->validated("email")),
                    "password"=>Hash::make($request->validated("password")),
                    "id_service"=>(int)$request->validated("service")
                  ]; 
               $admin->update($user);   
            return to_route('profile',["admin"=>$admin->id])->with("success","Votre profil a étè mis à jour avec succéss.");      
         }else{
             return to_route('profile',["admin"=>$admin->id])->with("erreur","Veuiller entrer le bon ancien mot de passe.C'est pour des raisons de sécurité."); 
         }
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function payementPrestataire(Request $request){
         try {
               //  $repasfaux=repas_jour::whereYear("created_at",Carbon::now()->year)->get()->groupBy(function($meal){
        //     return $meal->created_at->locale('fr')->translatedFormat("Y F");
        //  });
           $years=commande::select(DB::raw('YEAR(created_at) as year'))->distinct()->orderBy("year","desc")->get();
           $months=commande::select(DB::raw('MONTH(created_at) as month'))->distinct()->orderBy("month","asc")->get()->map(function($month){
           return [
            "numberMonth"=>$month->month,
            "nameMonth"=>Carbon::create()->month($month->month)->locale("fr")->monthName];  
           });
        $query=$request->query();
        $requete=repas_jour::query();
        if(!isset($query["annee"])){
        // $repas= repas_jour::select(DB::raw("YEAR(created_at) as year"),DB::raw("MONTH(created_at) as month"),
        // DB::raw("COUNT(*) as total"))->whereYear("created_at",Carbon::now()->year)->groupBy('year','month')->orderBy("year")->orderBy("month")->get();
        $repas=repas_jour::whereYear("created_at",Carbon::now()->year)->orderBy("created_at","desc")->get()->groupBy(function($meal){
             return $meal->created_at->locale('fr')->translatedFormat("F Y");
        });
        $prestataire=repas_jour::whereYear("created_at",Carbon::now()->year)->first()->menu->prestataire;
        return view("admin.paiementprestataire",["repas"=>$repas,"prestataire"=>$prestataire,"years"=>$years,"months"=>$months]);
        exit;
        }
        if(isset($query["mois"])&& !empty($query["mois"])){
          $requete->whereMonth("created_at",$query["mois"]);
        }
         if(isset($query["annee"])&& !empty($query["annee"])){
          $requete->whereYear("created_at",$query["annee"]);
        }
        $repas=$requete->orderBy("created_at","desc")->get()->groupBy(function($meal){
             return $meal->created_at->locale('fr')->translatedFormat("F Y");
        });
        $prestataire=repas_jour::whereYear("created_at",$query["annee"])->first()->menu->prestataire;
        return view("admin.paiementprestataire",["repas"=>$repas,"prestataire"=>$prestataire,"years"=>$years,"months"=>$months]);
            
        } catch (\Exception $e) {
            return view("errors.500");
        }  
    }
    public function downloadConsommation(int $month, int $year){
       try {
            $month=(int)$month;
            $requete=commande::whereMonth("created_at",$month)->whereYear("created_at",$year);
            $commandes=$requete->get();
            $consommations=[];
         foreach($commandes as $commande){
            if(key_exists($commande->id_employe,$consommations)){
                $consommations["$commande->id_employe"]["plats"]+=1;
            }else{
               $consommations["$commande->id_employe"]=["commandeUser"=>$commande->employe,"plats"=>1];
            }     
           }
           $month=Carbon::create()->month($month)->locale("fr")->monthName;
        //    return view("admin.consommationEmployee",["consommations"=>$consommations,"month"=>$month,"year"=>$year]);
        $pdf=Pdf::loadView("admin.consommationEmployee",["consommations"=>$consommations,"month"=>$month,"year"=>$year]);
        //    dd($pdf); 
        return $pdf->download('Consommation_Employees_'.$month."_".$year.".pdf");
       } catch (\Exception $e) {
        return view("errors.500");
       }
    }

    public function logout(User $user){
        try {
            Auth::logout($user->id);
        return to_route("sign-in")->with("success","Vous avez été déconnecté de votre compte avec succéss");
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
}
