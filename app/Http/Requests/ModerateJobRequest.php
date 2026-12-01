<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModerateJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            //'status' => ['required', Rule::in(['approved', 'rejected', 'removed'])],
            'status' => ['required', Rule::in(['active', 'suspended'])],
        ];
    }

    public function messages(): array
    {
        return [
            'status' => 'The status only have values active and suspended.',
        ];
    }

}
