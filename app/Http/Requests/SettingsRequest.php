<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'meta_title' => 'required|string|max:255',
            'og_title' => 'required|string|max:255',
            'meta_description' => 'required|string|max:500',
            'og_description' => 'required|string|max:500',
            'meta_keywords' => 'required|string|max:500',
            // ✅ تحقق من أبعاد الشعار بالضبط 226x46
            'logo' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,svg',
                'max:2048',
               
            ],
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'facebook' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'meta_title.required' => 'حقل عنوان الميتا مطلوب',
            'meta_title.string' => 'حقل عنوان الميتا يجب ان يكون نص',
            'meta_title.max' => 'حقل عنوان الميتا يجب ان لا يزيد عن 255 حرف',

            'og_title.required' => 'حقل عنوان OG مطلوب',
            'og_title.string' => 'حقل عنوان OG يجب ان يكون نص',
            'og_title.max' => 'حقل عنوان OG يجب ان لا يزيد عن 255 حرف',

            'meta_description.required' => 'حقل وصف الميتا مطلوب',
            'meta_description.string' => 'حقل وصف الميتا يجب ان يكون نص',
            'meta_description.max' => 'حقل وصف الميتا يجب ان لا يزيد عن 500 حرف',

            'og_description.required' => 'حقل وصف OG مطلوب',
            'og_description.string' => 'حقل وصف OG يجب ان يكون نص',
            'og_description.max' => 'حقل وصف OG يجب ان لا يزيد عن 500 حرف',

            'meta_keywords.required' => 'حقل الكلمات المفتاحية مطلوب',
            'meta_keywords.string' => 'حقل الكلمات المفتاحية يجب ان يكون نص',
            'meta_keywords.max' => 'حقل الكلمات المفتاحية يجب ان لا يزيد عن 500 حرف',

            'logo.image' => 'حقل الشعار يجب ان يكون صورة',
            'logo.mimes' => 'حقل الشعار يجب ان يكون من نوع: jpeg, png, jpg, gif, svg',
            'logo.max' => 'حجم صورة الشعار يجب ان لا يزيد عن 2 ميجا',
            

            'favicon.image' => 'حقل الفافيكون يجب ان يكون صورة',
            'favicon.mimes' => 'حقل الفافيكون يجب ان يكون من نوع: jpeg, png, jpg, gif, svg',
            'favicon.max' => 'حجم صورة الفافيكون يجب ان لا يزيد عن 2 ميجا',

            'facebook.url' => 'رابط الفيسبوك غير صالح',
            'facebook.max' => 'رابط الفيسبوك يجب ان لا يزيد عن 255 حرف',
            'twitter.url' => 'رابط تويتر غير صالح',
            'twitter.max' => 'رابط تويتر يجب ان لا يزيد عن 255 حرف',
            'instagram.url' => 'رابط الانستغرام غير صالح',
            'instagram.max' => 'رابط الانستغرام يجب ان لا يزيد عن 255 حرف',
            'linkedin.url' => 'رابط لينكدان غير صالح',
            'linkedin.max' => 'رابط لينكدان يجب ان لا يزيد عن 255 حرف',
            'youtube.url' => 'رابط اليوتيوب غير صالح',
            'youtube.max' => 'رابط اليوتيوب يجب ان لا يزيد عن 255 حرف',

            'phone.string' => 'حقل الهاتف يجب ان يكون نص',
            'phone.max' => 'حقل الهاتف يجب ان لا يزيد عن 20 حرف',
            'email.email' => 'حقل البريد الالكتروني يجب ان يكون بريد الكتروني صالح',
            'email.max' => 'حقل البريد الالكتروني يجب ان لا يزيد عن 255 حرف',
            'status.required' => 'حقل الحالة مطلوب',
            'status.in' => 'قيمة الحالة غير صالحة',
        ];
    }
}
