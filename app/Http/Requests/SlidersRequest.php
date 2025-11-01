<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SlidersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // نتحقق من نوع الطلب (إضافة ولا تعديل)
        $rules = [
            'title' => 'required|string|max:100',
            'color_title' => 'nullable|max:100',
            'contect' => 'nullable|string|max:400',
            'link' => 'nullable|max:255',
        ];

        // لو الطلب إضافة (POST) نخلي الصورة مطلوبة
        if ($this->isMethod('post')) {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        } else {
            // لو تعديل (PUT أو PATCH) تبقى اختيارية
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'حقل اسم السليدر مطلوب.',
            'title.string' => 'حقل اسم السليدر يجب أن يكون نصاً.',
            'title.max' => 'حقل اسم السليدر يجب ألا يتجاوز 100 حرفاً.',
            'color_title.max' => 'حقل اللون يجب ألا يتجاوز 100 حرفاً.',
            'contect.string' => 'حقل المحتوى يجب أن يكون نصاً.',
            'contect.max' => 'حقل المحتوى يجب ألا يتجاوز 400 حرفاً.',
            'link.max' => 'حقل الرابط يجب ألا يتجاوز 255 حرفاً.',
            'image.required' => 'حقل الصورة مطلوب عند الإضافة فقط.',
            'image.image' => 'يجب أن تكون الصورة ملف صورة صالح.',
            'image.mimes' => 'يجب أن تكون الصورة من نوع: jpeg, png, jpg, gif, svg.',
            'image.max' => 'يجب ألا تتجاوز الصورة 2 ميغابايت.',
        ];
    }
}
