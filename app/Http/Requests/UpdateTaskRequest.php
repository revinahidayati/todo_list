<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, ValidationRule|array|string> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'string', 'in:low,medium,high'],
            'status' => ['required', 'string', 'in:pending,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
            'due_time' => ['nullable'],
            'list_id' => ['nullable', 'integer', 'exists:task_lists,id'],
            'reminder' => ['required', 'string', 'in:none,on_day,1_hour_before,1_day_before,custom'],
            'repeat' => ['required', 'string', 'in:none,daily,weekly,monthly,yearly'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
