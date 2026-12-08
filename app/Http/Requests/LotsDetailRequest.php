<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class LotsDetailRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'cut_number'        => ['required', 'string', 'min:1', 'max:50'],
            'pounds'            => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'quality'           => ['required', 'string', 'min:2', 'max:50'],
            'lots_reception_id' => ['required', 'integer', 'exists:lots_receptions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'cut_number.required'        => 'El número o tipo de corte es obligatorio.',
            'cut_number.max'             => 'El número de corte no puede superar los 50 caracteres.',
            'pounds.required'            => 'Debes ingresar las libras de este corte.',
            'pounds.numeric'             => 'Las libras del corte deben ser un número válido.',
            'pounds.min'                 => 'Las libras del corte deben ser mayores a 0.',
            'pounds.max'                 => 'Las libras del corte superan el límite permitido.',
            'quality.required'           => 'La calidad de la hoja es obligatoria.',
            'quality.min'                => 'La calidad debe tener al menos 2 caracteres.',
            'quality.max'                => 'La calidad no puede superar los 50 caracteres.',
            'lots_reception_id.required' => 'Debes seleccionar el lote de recepción padre.',
            'lots_reception_id.integer'  => 'El lote seleccionado no es válido.',
            'lots_reception_id.exists'   => 'El lote de recepción seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $lote = DB::table('lots_receptions')->where('id', $this->input('lots_reception_id'))->first();
            if (! $lote) {
                return;
            }

            $yaAsignadas = (float) DB::table('lots_details')
                ->where('lots_reception_id', $lote->id)
                ->when($this->currentRecordId(), fn ($q, $id) => $q->where('id', '!=', $id))
                ->sum('pounds');

            $disponible = max(0, (float) $lote->pounds_received - $yaAsignadas);
            $ingresadas = (float) $this->input('pounds');

            if (($yaAsignadas + $ingresadas) > ((float) $lote->pounds_received + 0.001)) {
                $validator->errors()->add(
                    'pounds',
                    sprintf('Las libras ingresadas (%.2f lbs) superan el saldo libre del lote (%.2f lbs disponibles de %.2f lbs).', $ingresadas, $disponible, (float) $lote->pounds_received)
                );
            }
        });
    }
}
