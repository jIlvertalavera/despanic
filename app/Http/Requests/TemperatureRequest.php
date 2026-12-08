<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class TemperatureRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'date_time'              => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:now'],
            'temperature_fahrenheit' => ['required', 'numeric', 'between:50,180'],
            'pilon_id'               => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_time.required'              => 'La fecha y hora de la lectura térmica son obligatorias.',
            'date_time.date'                  => 'La fecha y hora ingresadas no tienen un formato válido.',
            'date_time.after_or_equal'        => 'La fecha de lectura no puede ser anterior al año 2020.',
            'date_time.before_or_equal'       => 'No puedes registrar una lectura de temperatura con fecha u hora futura.',
            'temperature_fahrenheit.required' => 'Debes ingresar la temperatura en grados Fahrenheit (°F).',
            'temperature_fahrenheit.numeric'  => 'La temperatura debe ser un número válido.',
            'temperature_fahrenheit.between'  => 'La temperatura debe estar entre 50 °F y 180 °F.',
            'pilon_id.required'               => 'Debes seleccionar el pilón evaluado.',
            'pilon_id.integer'                => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'                 => 'El pilón seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $pilon = DB::table('pilons')->where('id', $this->input('pilon_id'))->first();
            if (! $pilon) {
                return;
            }

            if (in_array($pilon->status, ['Finalizado', 'Cerrado'], true)) {
                $validator->errors()->add('pilon_id', 'No se pueden registrar temperaturas en un pilón ya finalizado o cerrado.');
            }

            $armado = Carbon::parse($pilon->assembly_date)->startOfDay();
            if (Carbon::parse($this->input('date_time'))->lt($armado)) {
                $validator->errors()->add('date_time', 'La lectura no puede ser anterior al armado del pilón (' . $armado->format('d/m/Y') . ').');
            }
        });
    }
}
