<?php

namespace App\Http\Controllers;

use App\Http\Requests\mealRequest;
use App\Models\menu;
use App\Models\repas_jour;
use Illuminate\Support\Str;

class repasController extends Controller
{
    public function allMeal(){
         try {
            $meals=repas_jour::with("menu")->latest()->get();
            return view("admin.Repasjour.all-meal",["meals"=>$meals]);
        } catch (\Exception $e) {
           return view("errors.500");
        }
    }
    public function createMeal(){
        try {
            $menus=menu::all();    
            return view("admin.Repasjour.create-edit",["meal"=>new repas_jour(),"menus"=>$menus]);
        } catch (\Exception $e) {
           return view("errors.500");
        }
    }
    public function storeMeal(mealRequest $request){
         try {
            $code= Str::upper(Str::random(6));
       $code_reference="#".$code;
       foreach(repas_jour::all() as $repas){
         if($repas->code_reference==$code_reference){
            $code= Str::upper(Str::random(6));
            $code_reference="#".$code;
            exit;
         }
       }
       $bool=repas_jour::whereDate("created_at",today())->first();
    //    dd($bool->id);
       if(isset($bool->id)){
        return back()->with("erreur","Impossible d'enregistrer un deuxième repas du jour.On ne peut définir qu'un seul repas par jour.");
       }
        $data=[
        "id_menu"=>(int)$request->validated("id_menu"),
        "nbre_plats_jour"=>$request->validated("nbre_plats_jour"),
        "code_reference"=>$code_reference];
        repas_jour::create($data);
        return back()->with("success","Le repas du jour à été créer avec succéss.");

        } catch (\Exception $e) {
           return view("errors.500");
        }
    }
    public function editMeal(repas_jour $meal){
        try {
            $menus=menu::all();
            $code=$meal->code_reference;
            return view("admin.Repasjour.create-edit",["meal"=>$meal,"menus"=>$menus,"code"=>$code]);
        } catch (\Exception $e) {
           return view("errors.500");
        }
    }
    public function saveMeal(mealRequest $request,repas_jour $meal){
        try {
              $maxRepas=(int)$request->validated("nbre_plats_jour");
             if($meal->nbre_plats_jour > $maxRepas){
                   $repas=repas_jour::whereDate("created_at",today())->first()->commandes()->count();
                   if($repas > $maxRepas){
                     $repasValide=repas_jour::whereDate("created_at",today())->first()->commandes()->orderBy("created_at","asc")->limit($maxRepas)->get();
                     foreach($repasValide as $commande){
                       $commande->update(["status_commande"=>"VALIDER"]);
                     }
                     $nbrerepasAnnule=$repas-$maxRepas;
                     $repasAnnule=repas_jour::whereDate("created_at",today())->first()->commandes()->orderBy("created_at","desc")->limit($nbrerepasAnnule)->get();
                     foreach($repasAnnule as $commande){
                       $commande->update(["status_commande"=>"ANNULER"]);
                     }
                   }
             }else{
                 $repas=repas_jour::whereDate("created_at",today())->first()->commandes()->count();
                     $repasValide=repas_jour::whereDate("created_at",today())->first()->commandes()->orderBy("created_at","asc")->limit($repas)->get();
                     foreach($repasValide as $commande){
                       $commande->update(["status_commande"=>"VALIDER"]);

                     }
             }
             $meal->update(["nbre_plats_jour"=>$request->validated("nbre_plats_jour")]);
            return back()->with("success","Le repas du jour à étè mis à jour avec success.");
        } catch (\Exception $e) {
           return view("errors.500");
        }
           }
}
