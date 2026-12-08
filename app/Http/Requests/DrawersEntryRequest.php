<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DrawersEntryRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'number'              => ['required', 'string', 'min:1', 'max:50'],
            'weight_humedity'     => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'date_registration'   => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'control_oven'        => ['nullable', 'string', 'max:50'],
            'date_cycle'          => ['nullable', 'date', 'after_or_equal:date_registration', 'before_or_equal:today'],
            'start_time'          => ['nullable', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'scheduled_hours'     => ['nullable', 'numeric', 'min:0.5', 'max:240'],
            'average_temperature' => ['nullable', 'numeric', 'between:60,190'],
            'observations'        => ['nullable', 'string', 'max:1000'],
            'tobacco_classes_id'  => ['required', 'integer', 'exists:tobacco_classes,id'],
            'drying_reception_id' => ['required', 'integer', 'exists:drying_receptions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'number.required'                   => 'El número de entrada o cajón es obligatorio.',
            'number.max'                        => 'El número no puede superar los 50 caracteres.',
            'weight_humedity.required'          => 'Debes ingresar el peso húmedo registrado.',
            'weight_humedity.numeric'           => 'El peso húmedo debe ser un número válido.',
            'weight_humedity.min'               => 'El peso húmedo debe ser mayor a 0 libras.',
            'weight_humedity.max'               => 'El peso húmedo supera el límite permitido.',
            'date_registration.required'        => 'La fecha de registro es obligatoria.',
            'date_registration.date'            => 'La fecha de registro no es válida.',
            'date_registration.after_or_equal'  => 'La fecha de registro no puede ser anterior al año 2020.',
            'date_registration.before_or_equal' => 'La fecha de registro no puede ser futura.',
            'control_oven.max'                  => 'El nombre/código del horno no puede superar los 50 caracteres.',
            'date_cycle.date'                   => 'La fecha de ciclo no es válida.',
            'date_cycle.after_or_equal'         => 'La fecha de ciclo no puede ser anterior a la fecha de registro.',
            'date_cycle.before_or_equal'        => 'La fecha de ciclo no puede ser futura.',
            'start_time.regex'                  => 'La hora de inicio debe tener formato válido (HH:MM).',
            'scheduled_hours.numeric'           => 'Las horas programadas deben ser un número válido.',
            'scheduled_hours.min'               => 'El ciclo programado debe durar al menos 0.5 horas.',
            'scheduled_hours.max'               => 'Las horas programadas no pueden superar 240 horas.',
            'average_temperature.numeric'       => 'La temperatura promedio debe ser un número válido.',
            'average_temperature.between'       => 'La temperatura promedio del horno debe estar entre 60 °F y 190 °F.',
            'observations.max'                  => 'Las observaciones no pueden superar los 1,000 caracteres.',
            'tobacco_classes_id.required'       => 'Debes seleccionar la clase de tabaco.',
            'tobacco_classes_id.exists'         => 'La clase de tabaco seleccionada no existe.',
            'drying_reception_id.required'      => 'Debes seleccionar la recepción de secado.',
            'drying_reception_id.exists'        => 'La recepción de secado seleccionada no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $rec = DB::table('drying_receptions')->where('id', $this->input('drying_reception_id'))->first();
            if ($rec && Carbon::parse($this->input('date_registration'))->lt(Carbon::parse($rec->date_income)->startOfDay())) {
                $validator->errors()->add('date_registration', 'La fecha de registro no puede ser anterior al ingreso al secadero (' . Carbon::parse($rec->date_income)->format('d/m/Y') . ').');
            }
        });
    }
}
