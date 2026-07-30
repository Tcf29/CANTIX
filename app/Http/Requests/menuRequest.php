<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class menuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "menu"=>["required","min:3"],
            "photo"=>["required","image","max:2000"],
            "id_prestataire"=>["required","exists:users,id"]
        ];
    }
    public function messages()
    {
        return [
           "menu.required"=>"Le nom du menu est néccessaire",
           "menu.min"=>"Le nom du menu néccessite minimum 3 caractères.",
           "photo.required"=>"La photo du menu est néccessaire pour une meilleure expérience des employés",
           "photo.image"=>"Le format de l'image est incorrect",
           "photo.max"=>"La taille maximale de l'image est de 2 Mo",
           "id_prestataire.required"=>"Le choix du prestataire est nécessaire",
           "id_prestataire.exists"=>"Ce prestataire n'existe pas"
        ];
    }
}
