<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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
            'gender' => 'required|in:0,1',
            'email' => 'required|email|unique:admins,email,' . $this->id,
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:0,1',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المشرف مطلوب',
            'name.string' => 'اسم المشرف يجب ان يكون نص',
            'name.max' => 'اسم المشرف يجب ان لا يزيد عن 255 حرف',
            'gender.required' => 'جنس المشرف مطلوب',
            'gender.in' => 'جنس المشرف غير صحيح',
            'email.required' => 'البريد الالكتروني مطلوب',
            'email.email' => 'البريد الالكتروني غير صالح',
            'email.unique' => 'البريد الالكتروني موجود من قبل',
            'password.string' => 'كلمة المرور يجب ان تكون نص',
            'password.min' => 'كلمة المرور يجب الا تقل عن 6 حروف',
            'phone.string' => 'الهاتف يجب ان يكون نص',
            'phone.max' => 'الهاتف يجب الا يزيد عن 20 رقم',
            'status.required' => 'حالة المشرف مطلوبة',
            'status.in' => 'حالة المشرف غير صحيحة',
            'address.string' => 'العنوان يجب ان يكون نص',
            'address.max' => 'العنوان يجب الا يزيد عن 500 حرف',
            'image.image' => 'الملف يجب ان يكون صورة',
            'image.mimes' => 'الملف يجب ان يكون من نوع: jpeg, png, jpg, gif, svg',
            'image.max' => 'حجم الصورة يجب الا يزيد عن 2048 كيلوبايت',
        ];
    }
}
