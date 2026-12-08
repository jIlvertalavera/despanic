<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class DryingReceptionRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'date_income'            => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'weigth_gold'            => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'weight_damp'            => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'status'                 => ['required', 'string', 'max:50', Rule::in(['Pendiente', 'En Horno', 'En Proceso', 'Procesado', 'Finalizado'])],
            'destemming_clousure_id' => ['required', 'integer', 'exists:destemming_clousures,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_income.required'            => 'La fecha de ingreso al secadero es obligatoria.',
            'date_income.date'                => 'La fecha de ingreso no es válida.',
            'date_income.after_or_equal'      => 'La fecha de ingreso no puede ser anterior al año 2020.',
            'date_income.before_or_equal'     => 'La fecha de ingreso no puede ser futura.',
            'weigth_gold.required'            => 'Debes ingresar el peso gold recibido desde despalillo.',
            'weigth_gold.numeric'             => 'El peso gold debe ser un número válido.',
            'weigth_gold.min'                 => 'El peso gold debe ser mayor a 0 libras.',
            'weigth_gold.max'                 => 'El peso gold supera el límite permitido.',
            'weight_damp.required'            => 'Debes ingresar el peso húmedo al entrar al secadero.',
            'weight_damp.numeric'             => 'El peso húmedo debe ser un número válido.',
            'weight_damp.min'                 => 'El peso húmedo debe ser mayor a 0 libras.',
            'weight_damp.max'                 => 'El peso húmedo supera el límite permitido.',
            'status.required'                 => 'Debes seleccionar el estado de la recepción.',
            'status.in'                       => 'El estado seleccionado no es válido para secadero.',
            'destemming_clousure_id.required' => 'Debes seleccionar el cierre de despalillo de origen.',
            'destemming_clousure_id.integer'  => 'El cierre de despalillo seleccionado no es válido.',
            'destemming_clousure_id.exists'   => 'El cierre de despalillo seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $cierre = DB::table('destemming_clousures')->where('id', $this->input('destemming_clousure_id'))->first();
            if ($cierre && Carbon::parse($this->input('date_income'))->lt(Carbon::parse($cierre->date_clousure)->startOfDay())) {
                $validator->errors()->add('date_income', 'La fecha de ingreso al secadero no puede ser anterior al cierre de despalillo (' . Carbon::parse($cierre->date_clousure)->format('d/m/Y') . ').');
            }
        });
    }
}
