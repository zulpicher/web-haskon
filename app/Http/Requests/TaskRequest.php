<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'assigned_to' => [
                'required',
                'array',
                'min:1',
            ],

            'assigned_to.*' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'group_id' => [
                'required',
                'exists:groups,id',
            ],

            'status' => [
                'nullable',
                'in:todo,in_progress,completed,cancelled',
            ],

            'priority' => [
                'required',
                'in:low,medium,high,urgent',
            ],

            'due_date' => [
                'nullable',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Task title is required.',
            'title.max' => 'Task title may not exceed 255 characters.',
            'assigned_to.required' => 'Please assign at least one team member.',
            'assigned_to.array' => 'Invalid assignee selection.',
            'assigned_to.min' => 'Please assign at least one team member.',
            'assigned_to.*.required' => 'Invalid assignee selection.',
            'assigned_to.*.integer' => 'Invalid assignee selection.',
            'assigned_to.*.exists' => 'Selected user was not found.',
            'group_id.required' => 'Please select a group.',
            'group_id.exists' => 'Selected group was not found.',
            'status.in' => 'Invalid task status.',
            'priority.required' => 'Please select a priority level.',
            'priority.in' => 'Invalid priority level.',
            'due_date.date' => 'Please enter a valid due date.',
        ];
    }
}
