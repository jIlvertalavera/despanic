<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class ExitDryingRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'humedity_weight_entry' => ['required', 'numeric', 'min:1', 'max:99999999.99'],
            'weight_dry_exit'       => ['required', 'numeric', 'min:0.1', 'lte:humedity_weight_entry'],
            'quantity_bale'         => ['required', 'integer', 'min:1', 'max:500'],
            'remnat_weight'         => ['required', 'numeric', 'min:0', 'lte:weight_dry_exit'],
            'pickup_date'           => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'drying_reception_id'   => ['required', 'integer', 'exists:drying_receptions,id'],
            'tobacco_classes_id'    => ['required', 'integer', 'exists:tobacco_classes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'humedity_weight_entry.required' => 'Debes ingresar el peso húmedo de entrada.',
            'humedity_weight_entry.numeric'  => 'El peso húmedo debe ser un valor numérico.',
            'humedity_weight_entry.min'      => 'El peso húmedo debe ser de al menos 1 libra.',
            'humedity_weight_entry.max'      => 'El peso húmedo supera el límite permitido.',
            'weight_dry_exit.required'       => 'Debes ingresar el peso seco de salida.',
            'weight_dry_exit.numeric'        => 'El peso seco debe ser un valor numérico.',
            'weight_dry_exit.min'            => 'El peso seco debe ser mayor a 0 libras.',
            'weight_dry_exit.lte'            => 'Error de integridad: el peso seco de salida no puede superar el peso húmedo de entrada.',
            'quantity_bale.required'         => 'Debes indicar la cantidad de pacas obtenidas.',
            'quantity_bale.integer'          => 'La cantidad de pacas debe ser un número entero.',
            'quantity_bale.min'              => 'Debe registrarse al menos 1 paca.',
            'quantity_bale.max'              => 'La cantidad de pacas no puede superar 500 por salida.',
            'remnat_weight.required'         => 'Debes ingresar el peso remanente (usa 0 si no sobró).',
            'remnat_weight.numeric'          => 'El peso remanente debe ser un número válido.',
            'remnat_weight.min'              => 'El peso remanente no puede ser negativo.',
            'remnat_weight.lte'              => 'El peso remanente no puede superar el peso seco de salida.',
            'pickup_date.required'           => 'La fecha de salida es obligatoria.',
            'pickup_date.date'               => 'La fecha de salida no es válida.',
            'pickup_date.after_or_equal'     => 'La fecha de salida no puede ser anterior al año 2020.',
            'pickup_date.before_or_equal'    => 'La fecha de salida no puede ser futura.',
            'drying_reception_id.required'   => 'Debes seleccionar la recepción de secado.',
            'drying_reception_id.exists'     => 'La recepción de secado seleccionada no existe.',
            'tobacco_classes_id.required'    => 'Debes seleccionar la clase de tabaco.',
            'tobacco_classes_id.exists'      => 'La clase de tabaco seleccionada no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $rec = DB::table('drying_receptions')->where('id', $this->input('drying_reception_id'))->first();
            if ($rec && Carbon::parse($this->input('pickup_date'))->lt(Carbon::parse($rec->date_income)->startOfDay())) {
                $validator->errors()->add('pickup_date', 'La fecha de salida no puede ser anterior al ingreso al secadero (' . Carbon::parse($rec->date_income)->format('d/m/Y') . ').');
            }
        });
    }
}
