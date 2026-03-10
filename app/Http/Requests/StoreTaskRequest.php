<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable'],
            'task_date' => ['required', 'date'],
            // 'category_uuid' => ['nullable', 'uuid'],
            // 'category_id'   => ['nullable', Rule::exists('categories', 'id')->where('user_id', $this->user()->id)],
            // 'category_id'   => ['nullable', 'exists:categories,id'],

            // 'is_recurring'  => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a task title.',
            'description.required' => 'Please enter a task description.',
            'category_id.exists' => 'The selected category is invalid.',
        ];
    }
}
