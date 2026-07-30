<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class serviceRequest extends FormRequest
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
            //
            "nom_service"=>["required","min:4",Rule::unique("services","nom_service")->ignore($this->service)]
        ];
    }
    public function messages()
    {
        return
        [
            "nom_service.required"=>"Le service est requis",
            "nom_service.min"=>"Le nom du service doit être de minimun 4 caractéres",
            "nom_service.unique"=>"Le service a déja étè créer"
        ];
    }
}
