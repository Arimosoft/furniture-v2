<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CountriesRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'اسم المدينة مطلوب',
            'name.string' => 'اسم المدينة يجب ان يكون نص',
            'name.max' => 'اسم المدينة يجب ان لا يزيد عن 255 حرف',
            'status.required' => 'حالة المدينة مطلوبة',
            'status.in' => 'حالة المدينة غير صحيحة',
        ];
    }
}
