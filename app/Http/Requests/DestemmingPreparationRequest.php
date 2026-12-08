<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DestemmingPreparationRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'wet_date'     => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'bag_quantity' => ['required', 'integer', 'min:1', 'max:5000'],
            'pound_entry'  => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'pilon_id'     => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'wet_date.required'        => 'La fecha de mojado/preparación es obligatoria.',
            'wet_date.date'            => 'La fecha de preparación no tiene un formato válido.',
            'wet_date.after_or_equal'  => 'La fecha de preparación no puede ser anterior al año 2020.',
            'wet_date.before_or_equal' => 'La fecha de preparación no puede ser futura.',
            'bag_quantity.required'    => 'Debes ingresar la cantidad de sacos preparados.',
            'bag_quantity.integer'     => 'La cantidad de sacos debe ser un número entero.',
            'bag_quantity.min'         => 'Debes registrar al menos 1 saco.',
            'bag_quantity.max'         => 'La cantidad de sacos no puede superar 5,000.',
            'pound_entry.required'     => 'Debes ingresar las libras de entrada a preparación.',
            'pound_entry.numeric'      => 'Las libras de entrada deben ser un valor numérico.',
            'pound_entry.min'          => 'Las libras de entrada deben ser al menos 0.1 lbs.',
            'pound_entry.max'          => 'Las libras de entrada superan el límite permitido.',
            'pilon_id.required'        => 'Debes seleccionar el pilón de origen.',
            'pilon_id.integer'         => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'          => 'El pilón seleccionado no existe.',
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

            if (Carbon::parse($this->input('wet_date'))->lt(Carbon::parse($pilon->assembly_date)->startOfDay())) {
                $validator->errors()->add('wet_date', 'La fecha de preparación no puede ser anterior al armado del pilón (' . Carbon::parse($pilon->assembly_date)->format('d/m/Y') . ').');
            }

            if ((float) $this->input('pound_entry') > (float) $pilon->weight) {
                $validator->errors()->add('pound_entry', sprintf('Las libras ingresadas (%.2f lbs) superan el peso total del pilón (%.2f lbs).', (float) $this->input('pound_entry'), (float) $pilon->weight));
            }
        });
    }
}
