<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;

class CreateCompanyRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => ['string', 'required'],
            'cnpj' => ['string', 'required'],
            'street' => ['string', 'required'],
            'number' => ['string', 'required'],
            'neighborhood' => ['string', 'required'],
            'city' => ['string', 'required'],
            'state' => ['string', 'required'],
            'country' => ['string', 'required'],
            'email' => ['string', 'required'],
            'password' => ['string', 'required'],
        ];
    }
}
