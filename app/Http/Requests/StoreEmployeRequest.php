<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeRequest extends FormRequest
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
            'departement_id' => 'required|integer',
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'email' => 'required|unique:employes,email',
            'contact' => 'required|unique:employes,contact',
            'montant_journalier' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'email.required' => 'Le mail est requis',
            'email.unique' => 'Le mail est déja pris',
            'contact.required' => 'Le numero de téléphone est requis',
            'contact.unique' => 'Le numero de telephone est déja pris'
        ];
    }
}
