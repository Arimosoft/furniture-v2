<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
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
            'link_title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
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
            'title.required' => 'حقل عنوان المقالة مطلوب.',
            'title.string' => 'حقل عنوان المقالة يجب أن يكون نصاً.',
            'title.max' => 'حقل عنوان المقالة يجب ألا يتجاوز 255 حرفاً.',

            'link_title.string' => 'حقل رابط العنوان يجب أن يكون نصاً.',
            'link_title.max' => 'حقل رابط العنوان يجب ألا يتجاوز 255 حرفاً.',

            'image.image' => 'حقل صورة المقالة يجب أن يكون صورة.',
            'image.mimes' => 'حقل صورة المقالة يجب أن يكون من نوع: jpeg, png, jpg, gif, svg.',
            'image.max' => 'حقل صورة المقالة يجب ألا يتجاوز 2048 كيلوبايت.',

            'description.string' => 'حقل وصف المقالة يجب أن يكون نصاً.',

            'meta_title.required' => 'حقل العنوان التعريفي مطلوب.',
            'meta_title.string' => 'حقل العنوان التعريفي يجب أن يكون نصاً.',
            'meta_title.max' => 'حقل العنوان التعريفي يجب ألا يتجاوز 255 حرفاً.',

            'og_title.required' => 'حقل عنوان اوبن جراف مطلوب.',
            'og_title.string' => 'حقل عنوان اوبن جراف يجب أن يكون نصاً.',
            'og_title.max' => 'حقل عنوان اوبن جراف يجب ألا يتجاوز 255 حرفاً.',

            'meta_description.required' => 'حقل وصف الميتا مطلوب.',
            'meta_description.string' => 'حقل وصف الميتا يجب أن يكون نصاً.',
            'meta_description.max' => 'حقل وصف الميتا يجب ألا يتجاوز 255 حرفاً.',

            'og_description.required' => 'حقل وصف اوبن جراف مطلوب.',
            'og_description.string' => 'حقل وصف اوبن جراف يجب أن يكون نصاً.',
            'og_description.max' => 'حقل وصف اوبن جراف يجب ألا يتجاوز 255 حرفاً.',

            'meta_keywords.required' => 'حقل الكلمات المفتاحية مطلوب.',
            'meta_keywords.string' => 'حقل الكلمات المفتاحية يجب أن يكون نصاً.',
            'meta_keywords.max' => 'حقل الكلمات المفتاحية يجب ألا يتجاوز 255 حرفاً.',
        ];
    }
}
