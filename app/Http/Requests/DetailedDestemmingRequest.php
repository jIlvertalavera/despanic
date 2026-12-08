<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DetailedDestemmingRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'detailed_week'          => ['nullable', 'string', 'max:50'],
            'days'                   => ['required', 'integer', 'min:1', 'max:31'],
            'pounds_tripe'           => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'pounds_sting'           => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'registration_date'      => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'destemming_delivery_id' => ['required', 'integer', 'exists:destemming_deliveries,id'],
            'tobacco_classes_id'     => ['required', 'integer', 'exists:tobacco_classes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'detailed_week.max'                  => 'La semana detallada no puede superar los 50 caracteres.',
            'days.required'                      => 'Debes indicar la cantidad de días trabajados.',
            'days.integer'                       => 'Los días deben ser un número entero.',
            'days.min'                           => 'Debe registrarse al menos 1 día.',
            'days.max'                           => 'Los días no pueden superar 31 por registro.',
            'pounds_tripe.required'              => 'Debes ingresar las libras de tripa/hoja limpia.',
            'pounds_tripe.numeric'               => 'Las libras de tripa deben ser un valor numérico.',
            'pounds_tripe.min'                   => 'Las libras de tripa deben ser mayores a 0.',
            'pounds_tripe.max'                   => 'Las libras de tripa superan el límite permitido.',
            'pounds_sting.required'              => 'Debes ingresar las libras de picadura (usa 0 si no hubo).',
            'pounds_sting.numeric'               => 'Las libras de picadura deben ser un valor numérico.',
            'pounds_sting.min'                   => 'Las libras de picadura no pueden ser negativas.',
            'pounds_sting.max'                   => 'Las libras de picadura superan el límite permitido.',
            'registration_date.required'         => 'La fecha de registro es obligatoria.',
            'registration_date.date'             => 'La fecha de registro no es válida.',
            'registration_date.after_or_equal'   => 'La fecha de registro no puede ser anterior al año 2020.',
            'registration_date.before_or_equal'  => 'La fecha de registro no puede ser futura.',
            'destemming_delivery_id.required'    => 'Debes seleccionar la entrega base de despalillo.',
            'destemming_delivery_id.integer'     => 'La entrega seleccionada no es válida.',
            'destemming_delivery_id.exists'      => 'La entrega de despalillo seleccionada no existe.',
            'tobacco_classes_id.required'        => 'Debes seleccionar la clase de tabaco.',
            'tobacco_classes_id.integer'         => 'La clase de tabaco seleccionada no es válida.',
            'tobacco_classes_id.exists'          => 'La clase de tabaco seleccionada no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $delivery = DB::table('destemming_deliveries')->where('id', $this->input('destemming_delivery_id'))->first();
            if ($delivery && Carbon::parse($this->input('registration_date'))->lt(Carbon::parse($delivery->delivery_date)->startOfDay())) {
                $validator->errors()->add('registration_date', 'La fecha de registro no puede ser anterior a la entrega base (' . Carbon::parse($delivery->delivery_date)->format('d/m/Y') . ').');
            }
        });
    }
}
