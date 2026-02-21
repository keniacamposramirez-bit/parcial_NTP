<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'color' => 'nullable|string|max:9|regex:/^#[0-9A-F]{6}$/i',
            'icono' => 'nullable|string|max:255',
            'estado' => 'boolean'
        ];
        
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['nombre'] = 'required|string|max:100|unique:categorias,nombre,' . $this->route('categoria');
        }
        
        return $rules;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la categoría es obligatorio',
            'nombre.unique' => 'Ya existe una categoría con ese nombre',
            'color.regex' => 'El color debe estar en formato hexadecimal (ej: #FF5733)'
        ];
    }
}