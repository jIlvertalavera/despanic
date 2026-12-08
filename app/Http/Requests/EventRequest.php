<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class EventRequest extends BaseDespanicRequest
{
    public function rules(): array
    {
        return [
            'type'         => ['required', 'string', 'min:3', 'max:100'],
            'date'         => ['required', 'date', 'after_or_equal:2020-01-01', 'before_or_equal:today'],
            'observations' => ['nullable', 'string', 'max:1000'],
            'pilon_id'     => ['required', 'integer', 'exists:pilons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'        => 'El tipo de evento o viraje es obligatorio.',
            'type.min'             => 'El tipo de evento debe tener al menos 3 caracteres.',
            'type.max'             => 'El tipo de evento no puede superar los 100 caracteres.',
            'date.required'        => 'La fecha del evento es obligatoria.',
            'date.date'            => 'La fecha del evento no es válida.',
            'date.after_or_equal'  => 'La fecha del evento no puede ser anterior al año 2020.',
            'date.before_or_equal' => 'La fecha del evento no puede ser futura.',
            'observations.max'     => 'Las observaciones no pueden superar los 1,000 caracteres.',
            'pilon_id.required'    => 'Debes seleccionar el pilón donde ocurrió el evento.',
            'pilon_id.integer'     => 'El pilón seleccionado no es válido.',
            'pilon_id.exists'      => 'El pilón seleccionado no existe.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $pilon = DB::table('pilons')->where('id', $this->input('pilon_id'))->first();
            if ($pilon && Carbon::parse($this->input('date'))->lt(Carbon::parse($pilon->assembly_date)->startOfDay())) {
                $validator->errors()->add('date', 'La fecha del evento no puede ser anterior al armado del pilón (' . Carbon::parse($pilon->assembly_date)->format('d/m/Y') . ').');
            }
        });
    }
}
