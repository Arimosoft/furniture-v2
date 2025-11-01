<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpinionsRequest extends FormRequest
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
            'title' => 'required|string|max:40',
            'contint_op' => 'nullable|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'حقل اسم السليدر مطلوب.',
            'title.string' => 'حقل اسم السليدر يجب أن يكون نصاً.',
            'title.max' => 'حقل اسم السليدر يجب ألا يتجاوز 40 حرفاً.',
            'contint_op.max' => 'حقل الوصف يجب ألا يتجاوز 255 حرفاً.',
            'image.required' => 'حقل الصورة مطلوب.',
            'image.image' => 'يجب أن تكون الصورة ملف صورة صالح.',
            'image.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, svg.',
            'image.max' => 'يجب ألا تتجاوز الصورة 2 ميغابايت.',
        ];
    }
}
