<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarcaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Por ahora, luego agregas autenticación
    }

    public function rules(): array
    {
        $rules = [
            'nombre' => 'required|string|max:100|unique:marcas,nombre',
            'descripcion' => 'nullable|string',
            'estado' => 'boolean'
        ];
        
        // Para actualizar, ignorar el registro actual en unique
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['nombre'] = 'required|string|max:100|unique:marcas,nombre,' . $this->route('marca');
        }
        
        return $rules;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre de la marca es obligatorio',
            'nombre.unique' => 'Ya existe una marca con ese nombre',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres'
        ];
    }
}