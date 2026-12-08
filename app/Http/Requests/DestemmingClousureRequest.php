<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DestemmingClousureRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'peso_gold'     => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'total_sting'   => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'total_vein'    => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'date_clousure' => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'pilon_id'      => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'peso_gold.required'            => 'Debes ingresar el peso gold (hoja limpia) del cierre.',
            'peso_gold.numeric'             => 'El peso gold debe ser un valor numérico.',
            'peso_gold.min'                 => 'El peso gold debe ser mayor a 0 libras.',
            'peso_gold.max'                 => 'El peso gold supera el límite permitido.',
            'total_sting.required'          => 'Debes ingresar el total de picadura (usa 0 si no aplica).',
            'total_sting.numeric'           => 'El total de picadura debe ser un número válido.',
            'total_sting.min'               => 'El total de picadura no puede ser negativo.',
            'total_sting.max'               => 'El total de picadura supera el límite permitido.',
            'total_vein.required'           => 'Debes ingresar el total de vena (usa 0 si no aplica).',
            'total_vein.numeric'            => 'El total de vena debe ser un número válido.',
            'total_vein.min'                => 'El total de vena no puede ser negativo.',
            'total_vein.max'                => 'El total de vena supera el límite permitido.',
            'date_clousure.required'        => 'La fecha de cierre de despalillo es obligatoria.',
            'date_clousure.date'            => 'La fecha de cierre no es válida.',
            'date_clousure.after_or_equal'  => 'La fecha de cierre no puede ser anterior al año 2020.',
            'date_clousure.before_or_equal' => 'La fecha de cierre no puede ser futura.',
            'pilon_id.required'             => 'Debes seleccionar el pilón correspondiente al cierre.',
            'pilon_id.integer'              => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'               => 'El pilón seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $pilon = DB::table('pilons')->where('id', $this->input('pilon_id'))->first();
            if ($pilon && Carbon::parse($this->input('date_clousure'))->lt(Carbon::parse($pilon->assembly_date)->startOfDay())) {
                $validator->errors()->add('date_clousure', 'La fecha de cierre no puede ser anterior al armado del pilón (' . Carbon::parse($pilon->assembly_date)->format('d/m/Y') . ').');
            }
        });
    }
}
