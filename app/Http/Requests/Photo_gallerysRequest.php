<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Photo_gallerysRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:40',
            'link' => 'nullable|max:255',
        ];

        // لو الطلب إضافة POST الصورة مطلوبة
        if ($this->isMethod('post')) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        } else {
            // لو تعديل PUT أو PATCH الصورة اختيارية
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'حقل اسم الصورة مطلوب.',
            'title.string' => 'حقل اسم الصورة يجب أن يكون نصاً.',
            'title.max' => 'حقل اسم الصورة يجب ألا يتجاوز 40 حرفاً.',
            'link.max' => 'حقل الرابط يجب ألا يتجاوز 255 حرفاً.',
            'image.required' => 'حقل الصورة مطلوب عند الإضافة فقط.',
            'image.image' => 'يجب أن تكون الصورة ملف صورة صالح.',
            'image.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, svg.',
            'image.max' => 'يجب ألا تتجاوز الصورة 2 ميغابايت.',
        ];
    }
}
