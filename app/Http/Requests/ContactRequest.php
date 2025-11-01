<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'titleLocation' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:400',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'حقل الاسم مطلوب.',
            'name.string' => 'حقل الاسم يجب أن يكون نصاً.',
            'name.max' => 'حقل الاسم يجب ألا يتجاوز 255 حرفاً.',

            'titleLocation.required' => 'حقل عنوان الموقع مطلوب.',
            'titleLocation.string' => 'حقل عنوان الموقع يجب أن يكون نصاً.',
            'titleLocation.max' => 'حقل عنوان الموقع يجب ألا يتجاوز 255 حرفاً.',

            'email.required' => 'حقل البريد الإلكتروني مطلوب.',
            'email.email' => 'حقل البريد الإلكتروني يجب أن يكون بريداً إلكترونياً صالحاً.',
            'email.max' => 'حقل البريد الإلكتروني يجب ألا يتجاوز 255 حرفاً.',

            'phone.required' => 'حقل رقم الهاتف مطلوب.',
            'phone.string' => 'حقل رقم الهاتف يجب أن يكون نصاً.',
            'phone.max' => 'حقل رقم الهاتف يجب ألا يتجاوز 20 حرفاً.',

            'location.required' => 'حقل الموقع مطلوب.',
            'location.string' => 'حقل الموقع يجب أن يكون نصاً.',
            'location.max' => 'حقل الموقع يجب ألا يتجاوز 400 حرفاً.',
        ];
    }
}
