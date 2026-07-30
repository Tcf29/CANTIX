<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class profileUserRequest extends FormRequest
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
            "email"=>["required","email",Rule::unique("users","email")->ignore($this->admin)],
            "password"=>["required","min:8","confirmed"],
            "password_ancien"=>["required","min:8"]
        ];
    }

    public function messages()
    {
        return [
            "name.required"=>"Le nom est requis.",
            "surname.required"=>"Le prénom est requis.",
            "email.required"=>"L'adresse email est requis.",
            "email.email"=>"Le format de l'adresse email est incorrecte.",
            "email.unique"=>"Cette adresse email est déja associé à un compte.",
            "password.required"=>"Le mot de passe est requis",
            "password.min"=>"Le mot de passe néccessite minimum 8 caractéres",
            "password.confirmed"=>"Les mots de passe ne correspondent pas.",
            "password_ancien.required"=>"L'ancien mot de passe est requis",
            "password_ancien.min"=>"L'ancien mot de passe néccessite minimum 8 caractéres",
        ];
    }
}
