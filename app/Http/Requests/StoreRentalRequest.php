<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreRentalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if(Auth::user()) {
            return true;
        }
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'car_id' => 'required|integer|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',

        ];
    }

    public function messages()
    {
        return [
            'car_id.required' => 'O campo carro é obrigatório.',
            'car_id.integer' => 'O campo carro deve ser um número inteiro.',
            'car_id.exists' => 'O carro selecionado não existe.',
            'start_date.required' => 'O campo data de início é obrigatório.',
            'start_date.date' => 'O campo data de início deve ser uma data válida.',
            'end_date.required' => 'O campo data de fim é obrigatório.',
            'end_date.date' => 'O campo data de fim deve ser uma data válida.',
            'end_date.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ];
    }
}
