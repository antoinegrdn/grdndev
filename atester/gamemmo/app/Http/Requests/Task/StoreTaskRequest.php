<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'                => 'required|string|max:255',
            'description'          => 'nullable|string',
            'type'                 => 'required|in:adulte,enfant',
            'priority'             => 'required|in:low,medium,high',
            'subject'              => 'nullable|string|max:100',
            'due_date'             => 'nullable|date',
            'due_time'             => 'nullable|date_format:H:i',
            'assigned_to'          => 'nullable|exists:users,id',
            'points'               => 'nullable|integer|min:0|max:1000',
            'duration_minutes'     => 'nullable|integer|min:1|max:1440',
            'is_daily'             => 'boolean',
            'is_recurring'         => 'boolean',
            'recurring_frequency'  => 'nullable|in:daily,weekly,monthly',
            'recurring_interval'   => 'nullable|integer|min:1|max:365',
            'recurring_days'       => 'nullable|array',
            'subtasks'             => 'nullable|array',
            'subtasks.*'           => 'string|max:255',
        ];
    }
}
