<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'min:3', Rule::unique('tasks')->ignore($this->route('task'))],
            'description' => 'required|min:10',
            'due_date' => 'required|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:to-do,in_progress,done',
            'creator_id' => 'required|exists:users,id',
            'assignee_id' => 'required|exists:users,id',
            'images' => 'nullable',
            'images.*' => 'image|mimes:jpg,png,jpeg|max:2048',
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.min' => 'The title must be at least 3 characters.',
            'title.unique' => 'The title has already been taken.',
            'description.required' => 'The description field is required.',
            'description.min' => 'The description must be at least 10 characters.',
            'due_date.required' => 'The due date field is required.',
            'due_date.date' => 'The due date must be a valid date.',
            'priority.required' => 'The priority field is required.',
            'priority.in' => 'The priority must be one of the following: low, medium, high, urgent.',
            'status.required' => 'The status field is required.',
            'status.in' => 'The status must be one of the following: to-do, in_progress, done.',
            'user_id.required' => 'The creator ID field is required.',
            'user_id.exists' => 'The selected creator ID is invalid.',
            'assignee_id.required' => 'The assignee ID field is required.',
            'assignee_id.exists' => 'The selected assignee ID is invalid.',
            'images.image' => 'Each file must be an image.',
            'images.mimes' => 'Each image must be a file of type: jpg, png, jpeg.',
            'images.max' => 'Each image must not exceed 2MB in size.',
        ];
    }
}
