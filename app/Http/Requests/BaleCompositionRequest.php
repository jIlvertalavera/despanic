<?php

namespace App\Http\Requests;

class BaleCompositionRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'pounds_contributed'  => ['required', 'numeric', 'min:0.1', 'max:500'],
            'remant'              => ['required', 'numeric', 'min:0', 'max:500'],
            'drying_reception_id' => ['required', 'integer', 'exists:drying_receptions,id'],
            'bale_drying_id'      => ['required', 'integer', 'exists:bale_dryings,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'pounds_contributed.required'  => 'Debes ingresar las libras aportadas a la composición.',
            'pounds_contributed.numeric'   => 'Las libras aportadas deben ser un valor numérico.',
            'pounds_contributed.min'       => 'Las libras aportadas deben ser mayores a 0.',
            'pounds_contributed.max'       => 'Las libras aportadas no pueden superar 500 lbs por paca.',
            'remant.required'              => 'Debes ingresar el remanente en libras (usa 0 si no sobró).',
            'remant.numeric'               => 'El remanente debe ser un valor numérico.',
            'remant.min'                   => 'El remanente no puede ser negativo.',
            'remant.max'                   => 'El remanente no puede superar las 500 libras.',
            'drying_reception_id.required' => 'Debes seleccionar la recepción de secado de origen.',
            'drying_reception_id.exists'   => 'La recepción de secado seleccionada no existe.',
            'bale_drying_id.required'      => 'Debes seleccionar la paca de secado correspondiente.',
            'bale_drying_id.exists'        => 'La paca de secado seleccionada no existe.',
        ];
    }
}
