<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManualstatisticsRequest extends FormRequest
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
            'title' => 'required|string|max:30',
            'value' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'حقل العنوان مطلوب',
            'title.string' => 'حقل العنوان يجب أن يكون نص',
            'title.max' => 'حقل العنوان يجب أن يكون أقل من 30 حرف',
            'value.required' => 'حقل القيمة مطلوب',
            'value.numeric' => 'حقل القيمة يجب أن يكون رقم',
        ];
    }
}
