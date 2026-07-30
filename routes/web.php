<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\authController;
use App\Http\Controllers\commandeController;
use App\Http\Controllers\employeeController;
use App\Http\Controllers\menuController;
use App\Http\Controllers\repasController;
use App\Http\Controllers\serviceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get("/",[commandeController::class,"index"])->name("index");
Route::prefix("auth/")->middleware("guest")->group(function(){
    Route::get("sign-up",[authController::class,"signUp"])->name("sign-up");
    Route::post("sign-up",[authController::class,"register"])->name("register");
    Route::get("sign-in",[authController::class,"signIn"])->name("sign-in");
    Route::post("login",[authController::class,"login"])->name("login");
});
Route::get("erreur-403",[authController::class,"erreur403"])->name("erreur-403");
Route::get("politique-confidentialite",[authController::class,"politique"])->name("politique");

Route::prefix("/")->middleware(["auth","isEmployee"])->group(function(){
Route::get("ticket",[commandeController::class,"commande"])->name("commande");
Route::get("profile/{employee}",[commandeController::class,"profile"])->name("compte");
Route::post("profile/{employee}",[commandeController::class,"profileSave"])->name("compte-save");
Route::get("logout/{employee}",[commandeController::class,"logoutEmployee"])->name("compte-logout");
Route::get("confirmation-commande",[commandeController::class,"confirmCommande"])->name("confirm-commande");
Route::get("ticket/recherche",[commandeController::class,"rechercheEmployee"])->name("recherche-employee");
});
Route::prefix("admin")->middleware(["auth","isAdmin"])->group(function(){
    Route::get("/dashboard",[adminController::class,"overview"])->name("dashboard");
    Route::get("/consumption-employees",[adminController::class,"consommationEmployee"])->name("consommation");
    Route::get("/consumption-employees/recherche",[adminController::class,"consommationEmployeeRecherche"])->name("consommation-recherche");
    Route::get("/payement-prestataire",[adminController::class,"payementPrestataire"])->name("payement");
    Route::get("/profile/{admin}",[adminController::class,"profile"])->name("profile");
    Route::post("/profile/{admin}",[adminController::class,"profileSave"])->name("profile-save");
    Route::get("/logout/{user}",[adminController::class,"logout"])->name("compte-logoutUser");
    Route::get("/consumption-employees/download/{month}/{year}",[adminController::class,"downloadConsommation"])->name("download");
    Route::prefix("menu")->group(function(){
        Route::get("/all-menu",[menuController::class,"allMenu"])->name("all-menu");
        Route::get("/create-menu",[menuController::class,"createMenu"])->name("create-menu");
        Route::post("/create-menu",[menuController::class,"storeMenu"])->name("store-menu");
        Route::get("/edit/{menu}",[menuController::class,"editMenu"])->name("edit-menu");
        Route::post("/edit/{menu}",[menuController::class,"saveMenu"])->name("save-menu");
    });
    Route::prefix("employee")->group(function(){
        Route::get("/all-employee",[employeeController::class,"allEmployee"])->name("all-employee");
        Route::get("/create-employee",[employeeController::class,"createEmployee"])->name("create-employee");
        Route::post("/create-employee",[employeeController::class,"storeEmployee"])->name("store-employee");
        Route::get("/edit/{employee}",[employeeController::class,"editEmployee"])->name("edit-employee");
        Route::post("/edit/{employee}",[employeeController::class,"saveEmployee"])->name("save-employee");
        // Route::post("/delete/{employee}",[employeeController::class,"deleteEmployee"])->name("delete-employee");
    });
    Route::prefix("meal")->group(function(){
        Route::get("/all-meal",[repasController::class,"allMeal"])->name("all-meal");
        Route::get("/create-meal",[repasController::class,"createMeal"])->name("create-meal");
        Route::post("/create-meal",[repasController::class,"storeMeal"])->name("store-meal");
        Route::get("/edit/{meal}",[repasController::class,"editMeal"])->name("edit-meal");
        Route::post("/edit/{meal}",[repasController::class,"saveMeal"])->name("save-meal");
    });
    Route::prefix("service")->group(function(){
        Route::get("/all-service",[serviceController::class,"allService"])->name("all-service");
        Route::get("/create-service",[serviceController::class,"createService"])->name("create-service");
        Route::post("/create-service",[serviceController::class,"storeService"])->name("store-service");
        Route::post("/edit/{service}",[serviceController::class,"saveService"])->name("save-service");
        Route::get("/edit/{service}",[serviceController::class,"editService"])->name("edit-service");
    });
});
