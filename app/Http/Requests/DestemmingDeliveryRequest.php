<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DestemmingDeliveryRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'delivery_date'             => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'bags_delivered'            => ['required', 'integer', 'min:1', 'max:5000'],
            'destemming_preparation_id' => ['required', 'integer', 'exists:destemming_preparations,id'],
            'pilon_id'                  => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'delivery_date.required'             => 'La fecha de entrega a despalillo es obligatoria.',
            'delivery_date.date'                 => 'La fecha de entrega no es válida.',
            'delivery_date.after_or_equal'       => 'La fecha de entrega no puede ser anterior al año 2020.',
            'delivery_date.before_or_equal'      => 'La fecha de entrega no puede ser futura.',
            'bags_delivered.required'            => 'Debes ingresar la cantidad de sacos entregados.',
            'bags_delivered.integer'             => 'Los sacos entregados deben ser un número entero.',
            'bags_delivered.min'                 => 'Debe entregarse al menos 1 saco.',
            'bags_delivered.max'                 => 'Los sacos entregados no pueden superar 5,000.',
            'destemming_preparation_id.required' => 'Debes seleccionar la preparación de origen.',
            'destemming_preparation_id.integer'  => 'La preparación seleccionada no es válida.',
            'destemming_preparation_id.exists'   => 'La preparación seleccionada no existe.',
            'pilon_id.required'                  => 'Debes seleccionar el pilón correspondiente.',
            'pilon_id.integer'                   => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'                    => 'El pilón seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $prep = DB::table('destemming_preparations')->where('id', $this->input('destemming_preparation_id'))->first();
            if (! $prep) {
                return;
            }

            if (Carbon::parse($this->input('delivery_date'))->lt(Carbon::parse($prep->wet_date)->startOfDay())) {
                $validator->errors()->add('delivery_date', 'La fecha de entrega no puede ser anterior a la preparación (' . Carbon::parse($prep->wet_date)->format('d/m/Y') . ').');
            }

            $yaEntregados = (int) DB::table('destemming_deliveries')
                ->where('destemming_preparation_id', $prep->id)
                ->when($this->currentRecordId(), fn ($q, $id) => $q->where('id', '!=', $id))
                ->sum('bags_delivered');

            $disponibles = max(0, (int) $prep->bag_quantity - $yaEntregados);
            $solicitados = (int) $this->input('bags_delivered');

            if (($yaEntregados + $solicitados) > (int) $prep->bag_quantity) {
                $validator->errors()->add(
                    'bags_delivered',
                    "Los sacos entregados ({$solicitados}) superan los sacos disponibles de esa preparación ({$disponibles} disponibles de {$prep->bag_quantity})."
                );
            }
        });
    }
}
