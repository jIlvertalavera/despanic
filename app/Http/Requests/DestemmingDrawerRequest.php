<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class DestemmingDrawerRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'number'             => ['required', 'string', 'min:1', 'max:50'],
            'pounds_tripe'       => ['required', 'numeric', 'min:0.1', 'max:99999999.99'],
            'collection_date'    => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'pilon_id'           => ['required', 'integer', 'exists:pilons,id'],
            'tobacco_classes_id' => ['required', 'integer', 'exists:tobacco_classes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'number.required'                 => 'El número o código del cajón es obligatorio.',
            'number.max'                      => 'El número de cajón no puede superar los 50 caracteres.',
            'pounds_tripe.required'           => 'Debes ingresar las libras de tripa en el cajón.',
            'pounds_tripe.numeric'            => 'Las libras del cajón deben ser un número válido.',
            'pounds_tripe.min'                => 'El cajón debe registrar al menos 0.1 libras.',
            'pounds_tripe.max'                => 'Las libras del cajón superan el límite permitido.',
            'collection_date.required'        => 'La fecha de recolección es obligatoria.',
            'collection_date.date'            => 'La fecha de recolección no es válida.',
            'collection_date.after_or_equal'  => 'La fecha de recolección no puede ser anterior al año 2020.',
            'collection_date.before_or_equal' => 'La fecha de recolección no puede ser futura.',
            'pilon_id.required'               => 'Debes seleccionar el pilón de origen.',
            'pilon_id.integer'                => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'                 => 'El pilón seleccionado no existe.',
            'tobacco_classes_id.required'     => 'Debes seleccionar la clase de tabaco del cajón.',
            'tobacco_classes_id.integer'      => 'La clase de tabaco seleccionada no es válida.',
            'tobacco_classes_id.exists'       => 'La clase de tabaco seleccionada no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $pilon = DB::table('pilons')->where('id', $this->input('pilon_id'))->first();
            if ($pilon && Carbon::parse($this->input('collection_date'))->lt(Carbon::parse($pilon->assembly_date)->startOfDay())) {
                $validator->errors()->add('collection_date', 'La fecha de recolección no puede ser anterior al armado del pilón (' . Carbon::parse($pilon->assembly_date)->format('d/m/Y') . ').');
            }
        });
    }
}
