<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServicesRequest extends FormRequest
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
            'link_title' => 'required|string|max:255',
            'whatsapp_number' => 'nullable|string|max:30',
            'description' => 'required|string',
            'image_icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'required|string|max:255',
            'og_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:255',
            'og_description' => 'required|string|max:255',
            'meta_keywords' => 'required|string|max:255',

        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان الخدمة مطلوب',
            'title.string' => 'عنوان الخدمة يجب ان يكون نص',
            'title.max' => 'عنوان الخدمة يجب ان لا يزيد عن 255 حرف',
            'link_title.required' => 'رابط الخدمة مطلوب',
            'link_title.string' => 'رابط الخدمة يجب ان يكون نص',
            'link_title.max' => 'رابط الخدمة يجب ان لا يزيد عن 255 حرف',
            'whatsapp_number.string' => 'رقم الواتساب يجب ان يكون نص',
            'whatsapp_number.max' => 'رقم الواتساب يجب ان لا يزيد عن 30 حرف',
            'description.required' => 'وصف الخدمة مطلوب',
            'description.string' => 'وصف الخدمة يجب ان يكون نص',
            'image_icon.image' => 'ايقونة الخدمة يجب ان تكون صورة',
            'image_icon.mimes' => 'ايقونة الخدمة يجب ان تكون من نوع: jpeg, png, jpg, gif, svg',
            'image_icon.max' => 'ايقونة الخدمة يجب ان لا يزيد حجمها عن 2 ميجابايت',
            'image.image' => 'صورة الخدمة يجب ان تكون صورة',
            'image.mimes' => 'صورة الخدمة يجب ان تكون من نوع: jpeg, png, jpg, gif, svg',
            'image.max' => 'صورة الخدمة يجب ان لا يزيد حجمها عن 2 ميجابايت',
            'meta_title.required' => 'عنوان الميتا مطلوب',
            'meta_title.string' => 'عنوان الميتا يجب ان يكون نص',
            'meta_title.max' => 'عنوان الميتا يجب ان لا يزيد عن 255 حرف',
            'og_title.required' => 'عنوان اوجي مطلوب',
            'og_title.string' => 'عنوان اوجي يجب ان يكون نص',
            'og_title.max' => 'عنوان اوجي يجب ان لا يزيد عن 255 حرف',
            'meta_description.required' => 'وصف الميتا مطلوب',
            'meta_description.string' => 'وصف الميتا يجب ان يكون نص',
            'meta_description.max' => 'وصف الميتا يجب ان لا يزيد عن 255 حرف',
            'og_description.required' => 'وصف اوجي مطلوب',
            'og_description.string' => 'وصف اوجي يجب ان يكون نص',
            'og_description.max' => 'وصف اوجي يجب ان لا يزيد عن 255 حرف',
            'meta_keywords.required' => 'كلمات الميتا مفتاحية مطلوبة',
            'meta_keywords.string' => 'كلمات الميتا مفتاحية يجب ان تكون نص',
            'meta_keywords.max' => 'كلمات الميتا مفتاحية يجب ان لا يزيد عن 255 حرف',
        ];
    }
}
