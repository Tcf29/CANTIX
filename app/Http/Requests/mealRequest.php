<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class mealRequest extends FormRequest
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
            "id_menu"=>["required","exists:menus,id"],
            "nbre_plats_jour"=>["required","min:1"]
        ];
    }
    public function messages()
    {
        return [
          "id_menu.required"=>"Le choix du repas du jour est requis",
          "id_menu.exists"=>"Le repas du jour que vous avez selectionnez ne correspond à aucun menu",
          "nbre_plats_jour.required"=>"Le nombre de plats maximum est requis.",
          "nbre_plats_jour.required"=>"Le nombre de plats minimum est 1."
        ];
    }
}
