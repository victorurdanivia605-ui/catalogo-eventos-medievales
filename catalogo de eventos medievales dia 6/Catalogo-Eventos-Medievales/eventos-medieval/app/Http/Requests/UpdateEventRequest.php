<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:3', 'max:150'],
            'description' => ['sometimes', 'required', 'string', 'min:10', 'max:2000'],
            'event_date' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'start_time' => ['sometimes', 'required', 'date_format:H:i'],
            'end_time' => ['sometimes', 'required', 'date_format:H:i'],
            'location' => ['sometimes', 'required', 'string', 'min:3', 'max:180'],
            'theme' => ['sometimes', 'required', 'string', 'min:3', 'max:180'],
            'clothing_suggestion' => ['sometimes', 'nullable', 'string', 'max:300'],
            'capacity' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->has('start_time') || $validator->errors()->has('end_time')) {
                return;
            }

            $event = $this->route('event');
            if (!$event instanceof Event) {
                return;
            }

            $start = substr((string) $this->input('start_time', $event->start_time), 0, 5);
            $end = substr((string) $this->input('end_time', $event->end_time), 0, 5);
            if ($end <= $start) {
                $validator->errors()->add('end_time', 'La hora de cierre debe ser posterior a la hora de inicio.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'title' => 'título', 'description' => 'descripción', 'event_date' => 'fecha',
            'start_time' => 'hora de inicio', 'end_time' => 'hora de cierre',
            'location' => 'lugar', 'theme' => 'temática',
            'clothing_suggestion' => 'vestimenta sugerida', 'capacity' => 'capacidad',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'El título del evento es obligatorio.',
            'title.min' => 'El título debe tener al menos 3 caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
            'event_date.required' => 'Selecciona la fecha del evento.',
            'event_date.date_format' => 'La fecha debe tener el formato año-mes-día.',
            'start_time.required' => 'Indica la hora de inicio.',
            'start_time.date_format' => 'La hora de inicio no tiene un formato válido.',
            'end_time.required' => 'Indica la hora de cierre.',
            'end_time.date_format' => 'La hora de cierre no tiene un formato válido.',
            'location.required' => 'El lugar del evento es obligatorio.',
            'location.min' => 'El lugar debe tener al menos 3 caracteres.',
            'theme.required' => 'La temática es obligatoria.',
            'theme.min' => 'La temática debe tener al menos 3 caracteres.',
            'capacity.integer' => 'La capacidad debe ser un número entero.',
            'capacity.min' => 'La capacidad mínima es de una plaza.',
            'capacity.max' => 'La capacidad máxima permitida es de 100000 plazas.',
            'clothing_suggestion.max' => 'La sugerencia de vestimenta no puede superar los 300 caracteres.',
        ];
    }
}
