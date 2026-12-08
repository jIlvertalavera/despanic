<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseDespanicRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $cleaned = [];

        foreach ($this->all() as $key => $value) {
            if (! is_string($value)) {
                $cleaned[$key] = $value;
                continue;
            }

            $sanitized = trim((string) preg_replace('/\s+/', ' ', strip_tags($value)));

            if ($sanitized === '') {
                $cleaned[$key] = null;
                continue;
            }

            if (in_array($key, $this->uppercaseFields(), true)) {
                $sanitized = mb_strtoupper($sanitized, 'UTF-8');
            }

            if (in_array($key, $this->numericFields(), true)) {
                $sanitized = str_replace(',', '.', $sanitized);
            }

            $cleaned[$key] = $sanitized;
        }

        $this->merge($cleaned);
    }

    protected function currentRecordId(): mixed
    {
        $params = $this->route()?->parameters() ?? [];
        if (empty($params)) {
            return null;
        }
        $first = reset($params);

        return is_object($first) && method_exists($first, 'getKey') ? $first->getKey() : $first;
    }

    protected function uppercaseFields(): array
    {
        return ['code', 'employee_code', 'number', 'bale_code', 'bale_number', 'pylon_origin'];
    }

    protected function numericFields(): array
    {
        return [
            'pounds_received', 'pounds', 'weight', 'pounds_contributed',
            'temperature_fahrenheit', 'pound_entry', 'total_pounds',
            'pounds_tripe', 'pounds_sting', 'peso_gold', 'total_sting', 'total_vein',
            'weigth_gold', 'weight_damp', 'weight_humedity', 'scheduled_hours',
            'average_temperature', 'weight_dry_exit', 'humedity_weight_entry',
            'remnat_weight', 'weight_gold', 'weight_dry', 'loss_humedity',
            'percentage_loss', 'weight_remnant', 'hours_total', 'net_weight', 'remant',
        ];
    }
}
