<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Action_stepsRequest extends FormRequest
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
            'name'=> 'required|string|max:70',
            'description_details' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'اسم الخطة مطلوب',
            'name.string' => 'اسم الخطة يجب ان يكون نص',
            'name.max' => 'اسم الخطة يجب ان لا يزيد عن 70 حرف',
            'description_details.required' => 'وصف الخطة مطلوب',
        ];
    }
}
