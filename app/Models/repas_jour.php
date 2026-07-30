<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class repas_jour extends Model
{
    use HasFactory;

    protected $fillable = [
        "id_menu",
        "nbre_plats_jour",
        "code_reference"
    ];
    public function menu(){
        return $this->belongsTo(menu::class,"id_menu");
    }
    public function commandes(){
        return $this->hasMany(commande::class,"id_repas_jour");
    }
}
