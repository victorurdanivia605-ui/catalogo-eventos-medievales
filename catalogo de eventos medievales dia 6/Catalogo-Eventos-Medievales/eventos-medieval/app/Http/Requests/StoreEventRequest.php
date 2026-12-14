<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'event_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'min:3', 'max:180'],
            'theme' => ['required', 'string', 'min:3', 'max:180'],
            'clothing_suggestion' => ['sometimes', 'nullable', 'string', 'max:300'],
            'capacity' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:100000'],
        ];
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
            'end_time.after' => 'La hora de cierre debe ser posterior a la hora de inicio.',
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
