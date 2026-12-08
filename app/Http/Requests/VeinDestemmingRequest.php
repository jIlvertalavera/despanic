<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class VeinDestemmingRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'amount_bags'     => ['required', 'integer', 'min:1', 'max:5000'],
            'total_pounds'    => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'date_weighing'   => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'vein_destemming' => ['nullable', 'string', 'max:100'],
            'pilon_id'        => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount_bags.required'          => 'Debes ingresar la cantidad de sacos de vena.',
            'amount_bags.integer'           => 'La cantidad de sacos debe ser un número entero.',
            'amount_bags.min'               => 'Debe registrarse al menos 1 saco de vena.',
            'amount_bags.max'               => 'La cantidad de sacos no puede superar 5,000.',
            'total_pounds.required'         => 'Debes ingresar las libras totales de vena.',
            'total_pounds.numeric'          => 'Las libras totales deben ser un número válido.',
            'total_pounds.min'              => 'El peso total de vena debe ser de al menos 0.1 lbs.',
            'total_pounds.max'              => 'El peso total de vena supera el límite permitido.',
            'date_weighing.required'        => 'La fecha de pesaje es obligatoria.',
            'date_weighing.date'            => 'La fecha de pesaje no es válida.',
            'date_weighing.after_or_equal'  => 'La fecha de pesaje no puede ser anterior al año 2020.',
            'date_weighing.before_or_equal' => 'La fecha de pesaje no puede ser futura.',
            'vein_destemming.max'           => 'El detalle de vena no puede superar los 100 caracteres.',
            'pilon_id.required'             => 'Debes seleccionar el pilón de origen.',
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
            if (! $pilon) {
                return;
            }

            if (Carbon::parse($this->input('date_weighing'))->lt(Carbon::parse($pilon->assembly_date)->startOfDay())) {
                $validator->errors()->add('date_weighing', 'La fecha de pesaje no puede ser anterior al armado del pilón (' . Carbon::parse($pilon->assembly_date)->format('d/m/Y') . ').');
            }

            if ((float) $this->input('total_pounds') > (float) $pilon->weight) {
                $validator->errors()->add('total_pounds', sprintf('Las libras de vena (%.2f lbs) no pueden superar el peso total del pilón (%.2f lbs).', (float) $this->input('total_pounds'), (float) $pilon->weight));
            }
        });
    }
}
