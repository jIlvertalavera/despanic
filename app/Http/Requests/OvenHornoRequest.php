<?php

namespace App\Http\Requests;

class OvenHornoRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'start_time'          => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'end_time'            => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'scheduled_hours'     => ['nullable', 'numeric', 'min:0.5', 'max:240'],
            'average_temperature' => ['nullable', 'numeric', 'between:60,190'],
            'observations'        => ['nullable', 'string', 'max:1000'],
            'drying_reception_id' => ['required', 'integer', 'exists:drying_receptions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_time.regex'             => 'La hora de inicio debe tener formato válido (HH:MM).',
            'end_time.regex'               => 'La hora de finalización debe tener formato válido (HH:MM).',
            'scheduled_hours.numeric'      => 'Las horas programadas deben ser un número válido.',
            'scheduled_hours.min'          => 'Las horas programadas deben ser al menos 0.5 horas.',
            'scheduled_hours.max'          => 'Las horas programadas no pueden superar 240 horas.',
            'average_temperature.numeric'  => 'La temperatura promedio debe ser un número válido.',
            'average_temperature.between'  => 'La temperatura promedio del horno debe estar entre 60 °F y 190 °F.',
            'observations.max'             => 'Las observaciones no pueden superar los 1,000 caracteres.',
            'drying_reception_id.required' => 'Debes seleccionar la recepción de secado asociada al horno.',
            'drying_reception_id.integer'  => 'La recepción de secado seleccionada no es válida.',
            'drying_reception_id.exists'   => 'La recepción de secado seleccionada no existe.',
        ];
    }
}
