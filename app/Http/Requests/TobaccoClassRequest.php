<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class TobaccoClassRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        $id = $this->currentRecordId();

        return [
            'code'           => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('tobacco_classes', 'code')->ignore($id)],
            'name'           => ['required', 'string', 'min:3', 'max:100', Rule::unique('tobacco_classes', 'name')->ignore($id)],
            'type'           => ['required', 'string', 'min:2', 'max:50'],
            'quality_status' => ['required', 'string', 'min:2', 'max:50'],
            'size'           => ['required', 'string', 'min:2', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'           => 'El código de la clase de tabaco es obligatorio.',
            'code.min'                => 'El código debe tener al menos 2 caracteres.',
            'code.max'                => 'El código no puede superar los 50 caracteres.',
            'code.regex'              => 'El código solo acepta letras mayúsculas, números y guiones (ej. SEC-C98).',
            'code.unique'             => 'Ya existe una clase de tabaco registrada con este código.',
            'name.required'           => 'El nombre de la clase de tabaco es obligatorio.',
            'name.min'                => 'El nombre debe tener al menos 3 caracteres.',
            'name.max'                => 'El nombre no puede superar los 100 caracteres.',
            'name.unique'             => 'Ya existe una clase de tabaco registrada con este nombre.',
            'type.required'           => 'El tipo de tabaco es obligatorio (ej. Seco, Viso, Ligero).',
            'type.min'                => 'El tipo debe tener al menos 2 caracteres.',
            'type.max'                => 'El tipo no puede superar los 50 caracteres.',
            'quality_status.required' => 'El estado de calidad es obligatorio (ej. Primera, Exportación).',
            'quality_status.min'      => 'El estado de calidad debe tener al menos 2 caracteres.',
            'quality_status.max'      => 'El estado de calidad no puede superar los 50 caracteres.',
            'size.required'           => 'El tamaño de hoja es obligatorio (ej. Grande, Mediana).',
            'size.min'                => 'El tamaño debe tener al menos 2 caracteres.',
            'size.max'                => 'El tamaño no puede superar los 50 caracteres.',
        ];
    }
}
