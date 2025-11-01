<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutRequest extends FormRequest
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
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // الصور المتعددة
            'description' => 'nullable|string',
            'meta_title' => 'required|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:255',
            // تعديل هنا للتحقق من الكلمات مفصولة بفاصلة
            'meta_keywords' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^([a-zA-Z0-9ء-ي\s]+,?\s?)*$/u'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'حقل العنوان مطلوب.',
            'title.string' => 'حقل العنوان يجب أن يكون نصاً.',
            'title.max' => 'حقل العنوان يجب ألا يتجاوز 255 حرفاً.',
            // 'image.image' => 'حقل الصورة يجب أن يكون صورة.',
            // 'image.mimes' => 'حقل الصورة يجب أن يكون من نوع: jpeg, png, jpg, gif, svg.',
            // 'image.max' => 'حقل الصورة يجب ألا يتجاوز 2048 كيلوبايت.',

            'image.*.image' => 'كل صورة من الصور المتعددة لازم تكون صورة صحيحة',
            'image.*.mimes' => 'كل صورة لازم تكون jpeg أو png أو jpg أو gif أو svg',
            'image.*.max' => 'كل صورة حجمها لا يزيد عن 2 ميجا',

            'description.string' => 'حقل الوصف يجب أن يكون نصاً.',
            'meta_title.required' => 'حقل عنوان الميتا مطلوب.',
            'meta_title.string' => 'حقل عنوان الميتا يجب أن يكون نصاً.',
            'meta_title.max' => 'حقل عنوان الميتا يجب ألا يتجاوز 255 حرفاً.',
            'og_title.string' => 'حقل عنوان اوجي يجب أن يكون نصاً.',
            'og_title.max' => 'حقل عنوان اوجي يجب ألا يتجاوز 255 حرفاً.',
            'meta_description.string' => 'حقل وصف الميتا يجب أن يكون نصاً.',
            'meta_description.max' => 'حقل وصف الميتا يجب ألا يتجاوز 255 حرفاً.',
            'og_description.string' => 'حقل وصف اوجي يجب أن يكون نصاً.',
            'og_description.max' => 'حقل وصف اوبن جراف يجب ألا يتجاوز 255 حرفاً.',
            'meta_keywords.string' => 'حقل كلمات الميتا يجب أن يكون نصاً.',
            'meta_keywords.regex' => 'حقل كلمات الميتا يجب أن يكون كلمات مفصولة بفاصلة.'
        ];
    }
}
