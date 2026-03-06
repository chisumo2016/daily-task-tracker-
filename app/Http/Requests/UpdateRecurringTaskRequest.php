<?php

namespace App\Http\Requests;

use App\Enums\TaskFrequency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRecurringTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //return \Auth::user()->can('manage', $this->recurringTask);

        return auth()->user()->can('manage', $this->route('recurring_task'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'         => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'category_uuid' => ['nullable', 'uuid'],
            'frequency'     => ['required', Rule::enum(TaskFrequency::class)],
            'days'          => ['nullable', 'array'],
            'days.*'        => ['string', Rule::in(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'])],
            'day_of_month'  => ['nullable', 'integer', 'min:1', 'max:31'],
            'start_date'   => ['nullable', 'date'],
            'end_date'     => ['nullable', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title.',
            'frequency.required' => 'Please select a frequency.',
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
        ];
    }
}
