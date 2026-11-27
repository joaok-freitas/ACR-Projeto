<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCarRequest extends FormRequest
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
            'make' => 'required|string|max:255|min:3',
            'model' => 'required|string|max:255|min:1',
            'year' => 'required|integer|min:1900|max:2100',
            'color' => 'required|string|max:255|min:3',
            'image' => 'nullable|string|url|max:255',
            'license_plate' => 'required|string|max:6|unique:cars,license_plate,'.$this->route('id'),
            'vclass' => 'required|exists:vclasses,id',
            'price_per_day' => 'required|numeric|gt:0|max:10000',
        ];
    }

    public function messages()
    {
        return [
            'make.required' => 'O campo marca é obrigatório.',
            'make.max' => 'O campo marca deve ter no máximo 255 caracteres.',
            'make.min' => 'O campo marca deve ter no mínimo 3 caracteres.',
            'make.string' => 'O campo marca deve ser texto.',
            'model.required' => 'O campo modelo é obrigatório.',
            'model.max' => 'O campo modelo deve ter no máximo 255 caracteres.',
            'model.min' => 'O campo modelo deve ter no mínimo 1 caractere.',
            'model.string' => 'O campo modelo deve ser texto.',
            'year.required' => 'O campo ano é obrigatório.',
            'year.integer' => 'O campo ano deve ser um número inteiro.',
            'year.max' => 'O campo ano deve ser menor que 2100',
            'year.min' => 'O campo ano deve ser maior que 1900',
            'color.required' => 'O campo cor é obrigatório.',
            'color.max' => 'O campo cor deve ter no máximo 255 caracteres.',
            'color.min' => 'O campo cor deve ter no mínimo 3 caracteres.',
            'color.string' => 'O campo cor deve ser texto.',
            'license_plate.required' => 'O campo matricula é obrigatório.',
            'license_plate.max' => 'O campo matricula deve ter no máximo 6 caracteres.',
            'license_plate.unique' => 'O campo matricula deve ser único.',
            'vclass.required' => 'O campo classe é obrigatório.',
            'vclass.exists' => 'O campo classe deve ser uma classe válida.',
            'price_per_day.required' => 'O campo valor por dia é obrigatório.',
            'price_per_day.numeric' => 'O campo valor por dia deve ser um número.',
            'price_per_day.gt' => 'O campo valor por dia deve ser maior que 0',
            'price_per_day.max' => 'O campo valor por dia deve ser menor que 10000',
            'image.string' => 'O campo imagem deve ser texto.',
            'image.url' => 'O campo imagem deve ser uma URL válida.',
            'image.max' => 'O campo imagem deve ter no máximo 255 caracteres.',
        ];
    }
}
