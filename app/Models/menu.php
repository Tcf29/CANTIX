<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class menu extends Model
{
    use HasFactory;
    protected $fillable = [
        "name_menu",
        "photo_menu",
        "id_prestataire"
    ];

    public function imageUrl(){
        return Storage::url($this->photo_menu);
    }
    public function meals(){
        return $this->hasMany(repas_jour::class,"id_menu");
    }

    public function prestataire(){
        return $this->belongsTo(User::class,"id_prestataire");
    }
}
