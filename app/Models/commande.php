<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class commande extends Model
{  
    use HasFactory;
    protected $fillable = [
        "id_employe",
        "id_repas_jour",
        "quantity",
        "status_commande",
        "ordre_commande_jour"
    ];
    public function repasJour(){
        return $this->belongsTo(repas_jour::class,"id_repas_jour");
    }

    public function employe(){
        return $this->belongsTo(User::class,"id_employe");
    }
}
