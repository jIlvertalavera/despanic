<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class PilonOriginRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'pounds_contributed' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'lots_reception_id'  => ['required', 'integer', 'exists:lots_receptions,id'],
            'pilon_id'           => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'pounds_contributed.required' => 'Debes ingresar las libras aportadas al pilón.',
            'pounds_contributed.numeric'  => 'Las libras aportadas deben ser un número válido.',
            'pounds_contributed.min'      => 'Las libras aportadas deben ser mayores a 0.',
            'pounds_contributed.max'      => 'Las libras aportadas superan el límite permitido.',
            'lots_reception_id.required'  => 'Debes seleccionar el lote de recepción de origen.',
            'lots_reception_id.integer'   => 'El lote seleccionado no es válido.',
            'lots_reception_id.exists'    => 'El lote de recepción seleccionado no existe.',
            'pilon_id.required'           => 'Debes seleccionar el pilón de destino.',
            'pilon_id.integer'            => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'             => 'El pilón seleccionado no existe.',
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

            $yaAportadas = (float) DB::table('pilon_origins')
                ->where('lots_reception_id', $lote->id)
                ->when($this->currentRecordId(), fn ($q, $id) => $q->where('id', '!=', $id))
                ->sum('pounds_contributed');

            $disponible = max(0, (float) $lote->pounds_received - $yaAportadas);
            $aporte     = (float) $this->input('pounds_contributed');

            if (($yaAportadas + $aporte) > ((float) $lote->pounds_received + 0.001)) {
                $validator->errors()->add(
                    'pounds_contributed',
                    sprintf('Las libras aportadas (%.2f lbs) exceden el saldo disponible del lote (%.2f lbs libres de %.2f lbs).', $aporte, $disponible, (float) $lote->pounds_received)
                );
            }
        });
    }
}
