<?php

namespace App\Http\Requests;

class LotsReceptionRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'producer'        => ['required', 'string', 'min:3', 'max:100', 'regex:/^[\pL\pN\s\.\,\-\&]+$/u'],
            'origin'          => ['required', 'string', 'min:3', 'max:100'],
            'date'            => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'pounds_received' => ['required', 'numeric', 'min:1', 'max:99999999.99'],
            'remarks'         => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'producer.required'        => 'El nombre del productor o finca es obligatorio.',
            'producer.min'             => 'El productor debe tener al menos 3 caracteres.',
            'producer.max'             => 'El productor no puede superar los 100 caracteres.',
            'producer.regex'           => 'El nombre del productor contiene caracteres no permitidos.',
            'origin.required'          => 'La procedencia u origen del lote es obligatoria.',
            'origin.min'               => 'El origen debe tener al menos 3 caracteres.',
            'origin.max'               => 'El origen no puede superar los 100 caracteres.',
            'date.required'            => 'La fecha de recepción es obligatoria.',
            'date.date'                => 'La fecha de recepción no tiene un formato válido.',
            'date.after_or_equal'      => 'La fecha de recepción no puede ser anterior al año 2020.',
            'date.before_or_equal'     => 'La fecha de recepción no puede ser futura.',
            'pounds_received.required' => 'Debes ingresar las libras recibidas.',
            'pounds_received.numeric'  => 'Las libras recibidas deben ser un valor numérico.',
            'pounds_received.min'      => 'El lote debe registrar al menos 1 libra recibida.',
            'pounds_received.max'      => 'Las libras recibidas superan la capacidad máxima permitida.',
            'remarks.max'              => 'Las observaciones no pueden superar los 1,000 caracteres.',
        ];
    }
}
