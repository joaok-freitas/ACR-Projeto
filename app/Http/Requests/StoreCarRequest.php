<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if(Auth::user() && Auth::user()->isAdmin) {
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
            'make' => 'required|max:255',
            'model' => 'required|max:255',
            'year' => 'required|integer',
            'color' => 'required|max:255',
            'image' => 'nullable|string',
            'license_plate' => 'required|string|max:6|unique:cars',
            'vclass' => 'required|exists:vclasses,id',
            'price_per_day' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'make.required' => 'O campo marca é obrigatório.',
            'make.max' => 'O campo marca deve ter no máximo 255 caracteres.',
            'model.required' => 'O campo modelo é obrigatório.',
            'model.max' => 'O campo modelo deve ter no máximo 255 caracteres.',
            'year.required' => 'O campo ano é obrigatório.',
            'year.integer' => 'O campo ano deve ser um número inteiro.',
            'color.required' => 'O campo cor é obrigatório.',
            'color.max' => 'O campo cor deve ter no máximo 255 caracteres.',
            'license_plate.required' => 'O campo matricula é obrigatório.',
            'license_plate.max' => 'O campo matricula deve ter no máximo 6 caracteres.',
            'license_plate.unique' => 'O campo matricula deve ser único.',
            'vclass.required' => 'O campo classe é obrigatório.',
            'vclass.exists' => 'O campo classe deve ser uma classe válida.',
            'price_per_day.required' => 'O campo valor por dia é obrigatório.',
            'price_per_day.numeric' => 'O campo valor por dia deve ser um número.',
            'image.string' => 'O campo imagem deve ser uma URL válida.',
        ];
    }
}
