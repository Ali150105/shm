<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = auth()->id();
        
        $rules = [
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'time' => 'required|date_format:H:i',
            'is_active' => 'boolean'
        ];

        $uniqueRule = Rule::unique('schedules')
            ->where('user_id', $userId)
            ->where('day_of_week', $this->day_of_week);

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $scheduleId = $this->route('schedule')->id;
            $rules['time'] .= '|' . $uniqueRule->ignore($scheduleId);
        } else {
            $rules['time'] .= '|' . $uniqueRule;
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'time.unique' => 'Ya existe un horario para este día y hora.',
            'day_of_week.in' => 'El día de la semana seleccionado no es válido.'
        ];
    }
}