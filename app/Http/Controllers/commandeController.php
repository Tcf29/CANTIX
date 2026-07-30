<?php

namespace App\Http\Controllers;

use App\Http\Requests\profileEmployeeRequest;
use App\Models\commande;
use App\Models\repas_jour;
use App\Models\service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class commandeController extends Controller
{
    public function index(){
        try {
            $meal=repas_jour::whereDate("created_at",today())->first();
            if(isset($meal)){
                $nbrePris=$meal->commandes()->count();
                if($meal->nbre_plats_jour >= $nbrePris){
                    $reste=$meal->nbre_plats_jour-$nbrePris;
                }else{
                    $reste=0;
                }
                $disabled=false;
                if($nbrePris>=$meal->nbre_plats_jour){
                //    return back()->with("info","Impossible de commander car le nombre de plats disponible pour ce repas du jour est épuisé");
                $disabled=true;
                }
            }else{
                $meal=null;
                $disabled=false;
                $reste=0;
            }
        //    dd($reste,$nbrePris,$meal);
            return view("index",["meal"=>$meal,"disabled"=>$disabled,"reste"=>$reste]);
        } catch (\Exception $e) {
           return view('errors.500');
        }
    }
    public function commande(){
         try {
               $commandes="";
        $ticket="";
        $user="";
        $years="";
        $plats="";
        $months="";
        if(auth()->user()){
            $user=User::find(auth()->user()->id);
            $commandes= $user->commandes()->whereMonth("created_at",Carbon::now()->month)->whereYear("created_at",Carbon::now()->year)->where("status_commande","VALIDER")->get(); 
           $ticket=$user->commandes()->whereDate("created_at",Carbon::today())->first();
           $plats=$user->commandes()->whereMonth("created_at",Carbon::now()->month)->whereYear("created_at",Carbon::now()->year)->where("status_commande","VALIDER")->count();
           $years=commande::select(DB::raw('YEAR(created_at) as year'))->distinct()->orderBy("year","desc")->get();
           $months=commande::select(DB::raw('MONTH(created_at) as month'))->distinct()->orderBy("month","asc")->get()->map(function($month){
           return [
            "numberMonth"=>$month->month,
            "nameMonth"=>Carbon::create()->month($month->month)->locale("fr")->monthName
           ];  
           });
           $moisActif=now()->locale('fr')->translatedFormat('F Y');
           $date=null;
        }
        // dd($years);
        return view("commande",["commandes"=>$commandes,"ticket"=>$ticket,"user"=>$user,"plats"=>$plats,"years"=>$years,"months"=>$months,"moisActif"=>$moisActif,"date"=>$date]);
        } catch (\Exception $e) {
            return view("errors.500");
        } 
    }
    public function profile(User $employee){
        try {
              $services=service::all();
     return view("moncompte",["user"=>$employee,"services"=>$services]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function profileSave(profileEmployeeRequest $request,User $employee){
        try {
            if(Hash::check($request->validated("password_ancien"),$employee->password)){
            $user=[
                    "name"=>strtoupper($request->validated("name")),
                    "surname"=>strtoupper($request->validated("surname")),
                    "email"=>strtolower($request->validated("email")),
                    "password"=>Hash::make($request->validated("password")),
                    "id_service"=>(int)$request->validated("service")
                 ]; 
               $employee->update($user);   
            return to_route('compte',["employee"=>$employee->id])->with("success","Votre profil a étè mis à jour avec succéss.");      
         }else{
             return to_route('compte',["employee"=>$employee->id])->with("erreur","Veuiller entrer le bon ancien mot de passe.C'est pour des raisons de sécurité."); 
         }
        } catch (\Exception $e) {
            return view("errors.500");
        }    
    }

    public function logoutEmployee(User $employee){
         try {
             Auth::logout($employee->id);
          return to_route("sign-in")->with("success","Vous avez été déconnecté de votre compte avec succéss");

        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function confirmCommande(){
        try {
                if(isset(auth()->user()->id)){
                        $meal = repas_jour::whereDate("created_at",today())->first();
                        $nbrePris=count($meal->commandes);
                        $user=User::find(auth()->user()->id);
                    
                        if($user->commandes()->whereDate('created_at',Carbon::today())->first()){
                            return back()->with("info","Impossible de commander car vous avez déja commander un plat pour cette journée");
                            exit;
                        }
                        $ordre=$nbrePris+1;
                    $commande=[
                        "id_employe"=>$user->id,
                        "id_repas_jour"=>$meal->id,
                        "quantity"=>1,
                        "status_commande"=>"VALIDER",
                        "ordre_commande_jour"=>$ordre
                    ]; 
                    commande::create($commande);
                    return to_route("commande");
                }else{
                    return to_route("sign-in")->with("connect","S'il vous plaît veuiller d'arbord vous connecter à votre compte avant de commander un repas");
                } 
            
        } catch (\Exception $e) {
            return "Echec de connexion à la base de donné pour cause: ".$e;
        }
    }
    public function rechercheEmployee(Request $request){
        try {
               if(auth()->user()){
            $user=User::find(auth()->user()->id);
            $ticket=$user->commandes()->whereDate("created_at",Carbon::today())->first();
           $years=commande::select(DB::raw('YEAR(created_at) as year'))->distinct()->orderBy("year","desc")->get();
           $months=commande::select(DB::raw('MONTH(created_at) as month'))->distinct()->orderBy("month","asc")->get()->map(function($month){
           return [
            "numberMonth"=>$month->month,
            "nameMonth"=>Carbon::create()->month($month->month)->locale("fr")->monthName
           ];  
           });
            $requete=commande::query();
            $plat=commande::query();
            // dd($requete);
            $query=$request->query();
            if($day=$query["jour"]){
             $requete->whereDay("created_at",$day);
             $plat->whereDay("created_at",$day);
            }
            if($month=$query["mois"]){
                $requete->whereMonth("created_at",$month);
                $plat->whereMonth("created_at",$month);
            }
            if($year=$query["annee"]){
               $requete->whereYear("created_at",$year);
               $plat->whereYear("created_at",$year);
            }
           $commandes=$requete->where("id_employe",$user->id)->where("status_commande","VALIDER")->get();
           $plats=$plat->where("id_employe",$user->id)->where("status_commande","VALIDER")->count();
           $moisActif=$query['jour']." ".Carbon::create()->month($query['mois'])->locale('fr')->monthName." ".$query['annee'];
           $date=$query['jour'];
        //    dd(empty($date));
           return view("commande",["commandes"=>$commandes,"ticket"=>$ticket,"user"=>$user,"plats"=>$plats,"years"=>$years,"months"=>$months,"moisActif"=>$moisActif,"date"=>$date]);
         }
         return to_route("sign-in");

        } catch (\Exception $e) {
            return view("errors.500");
        }
             }

    // public function commandeEmployee(){
    //     return view("admin.consommation");
    // }
}
