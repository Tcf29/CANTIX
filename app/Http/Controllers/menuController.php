<?php

namespace App\Http\Controllers;

use App\Http\Requests\menuRequest;
use App\Models\menu;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class menuController extends Controller
{
    public function allMenu(){
        try {
            return view("admin.menu.all-menu",["allMenu"=>menu::all()]);
        } catch (\Exception $e) {
             return view("errors.500");
        }
    }
    public function createMenu(){
         try {
            $prestataires=User::where("role","PRESTATAIRE")->get();
            return view("admin.menu.create-edit",["menu"=>new menu(),"prestataires"=>$prestataires]);
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function storeMenu(menuRequest $request){
         try {
            // dd($request->validated());
            $image=$request->validated("photo");
            $imagebd= $image->store("menu","public");
            // dd($imagebd);
           $menu=[
            "id_prestataire"=>(int)$request->validated("id_prestataire"),
            "name_menu"=>strtoupper($request->validated("menu")),
            "photo_menu"=>$imagebd,
           ];
            //   dd($menu);
           menu::create($menu);
          return to_route("create-menu")->with("success","Le menu à étè créer avec succèss");
        } catch (\Exception $e) {
            return view("errors.500");
        }
    }
    public function editMenu(menu $menu){
         try {
            $prestataires=User::where("role","PRESTATAIRE")->get();
             return view("admin.menu.create-edit",["menu"=>$menu ,"prestataires"=>$prestataires]);
        } catch (\Exception $e) {
             return view("errors.500");
        }   
    }
    public function saveMenu(menuRequest $request,menu $menu){
        try {
            // Storage::disk("public")->delete($menu->photo_menu);
            $image=$request->validated("photo");
            $imagebd= $image->store("menu","public");
           $menuform=[
            "name_menu"=>strtoupper($request->validated("menu")),
            "photo_menu"=>$imagebd,
            "id_prestataire"=>$request->validated("id_prestataire")
           ];
            $menu->update($menuform);
            return to_route("edit-menu",["menu"=>$menu])->with("success","Le menu à étè mis à jour avec success");
        } catch (\Exception $e) {
             return view("errors.500");
        }  
    }
}
