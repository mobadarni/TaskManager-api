<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // no auth yet
    }

    public function rules(): array
    {
        return [
            'title'       => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status'      => ['nullable', Rule::in(['todo','in_progress','done'])],
            'due_date'    => ['nullable','date'],
            'order'       => ['nullable','integer','min:0'],
        ];
    }
}
