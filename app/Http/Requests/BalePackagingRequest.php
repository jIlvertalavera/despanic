<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class BalePackagingRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        $id = $this->currentRecordId();

        return [
            'bale_number'       => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Z0-9\-]+$/', Rule::unique('bale_packagings', 'bale_number')->ignore($id)],
            'packing_date'      => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'class_name'        => ['required', 'string', 'min:2', 'max:100'],
            'provenance'        => ['required', 'string', 'min:2', 'max:100'],
            'pylon_origin'      => ['nullable', 'string', 'max:100'],
            'net_weight'        => ['required', 'numeric', 'min:10', 'max:500'],
            'status_bale'       => ['required', 'string', 'max:50', Rule::in(['Empacada', 'En Bodega', 'Lista para Despacho', 'Despachada'])],
            'registration_date' => ['required', 'date', 'after_or_equal:packing_date', 'before_or_equal:today'],
            'bale_drying_id'    => ['required', 'integer', 'exists:bale_dryings,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'bale_number.required'             => 'El número de paca es obligatorio.',
            'bale_number.min'                  => 'El número de paca debe tener al menos 3 caracteres.',
            'bale_number.max'                  => 'El número de paca no puede superar los 50 caracteres.',
            'bale_number.regex'                => 'El número de paca solo acepta letras mayúsculas, números y guiones (ej. PAC-2026-001).',
            'bale_number.unique'               => 'Este número de paca ya está registrado en el inventario.',
            'packing_date.required'            => 'La fecha de empaque es obligatoria.',
            'packing_date.date'                => 'La fecha de empaque no es válida.',
            'packing_date.after_or_equal'      => 'La fecha de empaque no puede ser anterior al año 2020.',
            'packing_date.before_or_equal'     => 'La fecha de empaque no puede ser futura.',
            'class_name.required'              => 'El nombre de la clase de tabaco es obligatorio.',
            'class_name.min'                   => 'La clase de tabaco debe tener al menos 2 caracteres.',
            'class_name.max'                   => 'La clase de tabaco no puede superar los 100 caracteres.',
            'provenance.required'              => 'La procedencia del tabaco es obligatoria.',
            'provenance.min'                   => 'La procedencia debe tener al menos 2 caracteres.',
            'provenance.max'                   => 'La procedencia no puede superar los 100 caracteres.',
            'pylon_origin.max'                 => 'El pilón de origen no puede superar los 100 caracteres.',
            'net_weight.required'              => 'Debes ingresar el peso neto de la paca.',
            'net_weight.numeric'               => 'El peso neto debe ser un valor numérico.',
            'net_weight.min'                   => 'El peso neto mínimo de una paca empacada es de 10 libras.',
            'net_weight.max'                   => 'El peso neto de una paca no puede superar las 500 libras.',
            'status_bale.required'             => 'Debes seleccionar el estado de la paca.',
            'status_bale.in'                   => 'El estado seleccionado no es válido para la paca.',
            'registration_date.required'       => 'La fecha de registro es obligatoria.',
            'registration_date.date'           => 'La fecha de registro no es válida.',
            'registration_date.after_or_equal' => 'La fecha de registro no puede ser anterior a la fecha de empaque.',
            'registration_date.before_or_equal'=> 'La fecha de registro no puede ser futura.',
            'bale_drying_id.required'          => 'Debes seleccionar la paca de secado de origen.',
            'bale_drying_id.exists'            => 'La paca de secado seleccionada no existe.',
        ];
    }
}
