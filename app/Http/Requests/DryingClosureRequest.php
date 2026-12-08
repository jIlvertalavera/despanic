<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class DryingClosureRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'extended_date'       => ['nullable', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'pickup_date'         => ['nullable', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'weight_gold'         => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'weight_damp'         => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'weight_dry'          => ['required', 'numeric', 'min:0.1', 'lte:weight_damp'],
            'loss_humedity'       => ['required', 'numeric', 'min:0', 'lte:weight_damp'],
            'percentage_loss'     => ['required', 'numeric', 'between:0,100'],
            'bales_total'         => ['required', 'integer', 'min:0', 'max:5000'],
            'weight_remnant'      => ['required', 'numeric', 'min:0', 'lte:weight_dry'],
            'hours_total'         => ['required', 'numeric', 'min:0.5', 'max:1000'],
            'final_status'        => ['required', 'string', 'max:50', Rule::in(['Cerrado', 'Finalizado', 'Aprobado', 'Observado'])],
            'date_cloused'        => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'drying_reception_id' => ['required', 'integer', 'exists:drying_receptions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'extended_date.date'            => 'La fecha de tendido no es válida.',
            'extended_date.before_or_equal' => 'La fecha de tendido no puede ser futura.',
            'pickup_date.date'              => 'La fecha de recogida no es válida.',
            'pickup_date.before_or_equal'   => 'La fecha de recogida no puede ser futura.',
            'weight_gold.required'          => 'El peso gold es obligatorio.',
            'weight_gold.numeric'           => 'El peso gold debe ser un número válido.',
            'weight_gold.min'               => 'El peso gold debe ser mayor a 0.',
            'weight_damp.required'          => 'El peso húmedo es obligatorio.',
            'weight_damp.numeric'           => 'El peso húmedo debe ser un número válido.',
            'weight_damp.min'               => 'El peso húmedo debe ser mayor a 0.',
            'weight_dry.required'           => 'El peso seco es obligatorio.',
            'weight_dry.numeric'            => 'El peso seco debe ser un número válido.',
            'weight_dry.min'                => 'El peso seco debe ser mayor a 0.',
            'weight_dry.lte'                => 'El peso seco no puede superar el peso húmedo.',
            'loss_humedity.required'        => 'La pérdida de humedad en libras es obligatoria.',
            'loss_humedity.numeric'         => 'La pérdida de humedad debe ser un valor numérico.',
            'loss_humedity.min'             => 'La pérdida de humedad no puede ser negativa.',
            'loss_humedity.lte'             => 'La pérdida de humedad no puede superar el peso húmedo.',
            'percentage_loss.required'      => 'El porcentaje de merma es obligatorio.',
            'percentage_loss.numeric'       => 'El porcentaje de merma debe ser un número válido.',
            'percentage_loss.between'       => 'El porcentaje de merma debe estar entre 0% y 100%.',
            'bales_total.required'          => 'El total de pacas es obligatorio.',
            'bales_total.integer'           => 'El total de pacas debe ser un número entero.',
            'bales_total.min'               => 'El total de pacas no puede ser negativo.',
            'weight_remnant.required'       => 'El peso remanente es obligatorio (usa 0 si no hubo).',
            'weight_remnant.numeric'        => 'El peso remanente debe ser un número válido.',
            'weight_remnant.min'            => 'El peso remanente no puede ser negativo.',
            'weight_remnant.lte'            => 'El peso remanente no puede superar el peso seco.',
            'hours_total.required'          => 'El total de horas de secado es obligatorio.',
            'hours_total.numeric'           => 'El total de horas debe ser un número válido.',
            'hours_total.min'               => 'El total de horas debe ser de al menos 0.5 horas.',
            'final_status.required'         => 'Debes seleccionar el estado final del cierre.',
            'final_status.in'               => 'El estado final seleccionado no es válido.',
            'date_cloused.required'         => 'La fecha de cierre es obligatoria.',
            'date_cloused.date'             => 'La fecha de cierre no es válida.',
            'date_cloused.before_or_equal'  => 'La fecha de cierre no puede ser futura.',
            'drying_reception_id.required'  => 'Debes seleccionar la recepción de secado.',
            'drying_reception_id.exists'    => 'La recepción de secado seleccionada no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $rec = DB::table('drying_receptions')->where('id', $this->input('drying_reception_id'))->first();
            if ($rec && Carbon::parse($this->input('date_cloused'))->lt(Carbon::parse($rec->date_income)->startOfDay())) {
                $validator->errors()->add('date_cloused', 'La fecha de cierre no puede ser anterior al ingreso al secadero (' . Carbon::parse($rec->date_income)->format('d/m/Y') . ').');
            }
        });
    }
}
