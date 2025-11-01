<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class News_tickerRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'link' => 'required|max:400',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'حقل العنوان مطلوب',
            'title.string' => 'حقل العنوان يجب أن يكون نص',
            'title.max' => 'حقل العنوان يجب أن يكون أقل من 255 حرف',
            'link.required' => 'حقل الرابط مطلوب',
            'link.max' => 'حقل الرابط يجب أن يكون أقل من 400 حرف',
        ];
    }
    
}
