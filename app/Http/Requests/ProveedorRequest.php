<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProveedorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'nombre' => 'required|string|max:150',
            'contacto' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:proveedores,email',
            'direccion' => 'nullable|string',
            'estado' => 'boolean'
        ];
        
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['email'] = 'nullable|email|unique:proveedores,email,' . $this->route('proveedor');
        }
        
        return $rules;
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del proveedor es obligatorio',
            'email.email' => 'El correo electrónico no es válido',
            'email.unique' => 'Este correo ya está registrado'
        ];
    }
}