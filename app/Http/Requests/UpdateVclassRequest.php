<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateVclassRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ( Auth::user() == null )
            return false;
        if ( ! Auth::user()->isAdmin )
            return false;
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O Nome da Classe é obrigatório.',
            'name.max' => 'O Nome da Classe não pode ter mais de 255 caracteres.',
            'description.max' => 'A Descrição da Classe não pode ter mais de 255 caracteres.',
        ];
    }
}
