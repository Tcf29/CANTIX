<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateUserRequest extends FormRequest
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
             "name"=>["required"],
            "surname"=>["required"],
            "service"=>["required","exists:services,id"],
            "role"=>["required","in:EMPLOYE,PRESTATAIRE,RH,ADMIN"],
        ];
    }

    public function messages()
    {
        return [
            "name.required"=>"Le nom est requis.",
            "surname.required"=>"Le prénom est requis.",
            "service.required"=>"Le choix du service auquel vous appartenez est nécessaire.",
            "service.exists"=>"Ce service n'existe pas.",
            "role.required"=>"Le rôle de l'utilisateur est requis",
            "role.in"=>"Le rôle que vous avez selectionner n'existe pas",
        ];
    }
}
