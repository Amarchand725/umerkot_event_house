<?php

namespace App\Modules\BusinessSetting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'value' => ['nullable', 'string', 'max:10000'],
            'status' => 'nullable|boolean',
        ];
    }
}
