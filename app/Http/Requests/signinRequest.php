<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class signinRequest extends FormRequest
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
            "email"=>["required","email","exists:users,email"],
            "password"=>["required","min:8"]
        ];
    }

    public function messages()
    {
        return [
           "email.required"=>"L'adresse email est requis",
           "email.email"=>"Le format de l'adresse email est incorrecte",
           "email.exists"=>"Cette adresse email n'est associé à aucun compte",
           "password.required"=>"Le mot de passe est requis",
           "password.min"=>"Le mot de passe néccesite minimum 8 caractéres"
        ];
    }
}
