<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDriverApplicationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Mantém apenas "+" e dígitos (aceita espaços, hífens, etc.).
        $phone = preg_replace('/[^\d+]/', '', (string) $this->input('phone'));

        $this->merge(['phone' => $phone]);
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            // Angola: +244 9XX XXX XXX
            'phone' => ['required', 'regex:/^\+244\d{9}$/'],
            'has_license' => ['required', 'in:sim,nao'],
            'vehicle_type' => ['required', 'in:carro,moto'],
            'owns_vehicle' => ['required', 'in:sim,nao'],
            'consent' => ['accepted'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Indica o teu nome.',
            'name.min' => 'O nome é demasiado curto.',
            'phone.required' => 'Indica o teu número de telefone.',
            'phone.regex' => 'Usa o formato +244 9XX XXX XXX.',
            'has_license.required' => 'Seleciona uma opção.',
            'vehicle_type.required' => 'Seleciona uma opção.',
            'owns_vehicle.required' => 'Seleciona uma opção.',
            'consent.accepted' => 'Tens de aceitar para continuar.',
        ];
    }
}
