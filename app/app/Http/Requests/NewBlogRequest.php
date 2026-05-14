<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewBlogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title' => 'required',
            'content' => 'required',
            'image' => 'nullable|image',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'فضلا اكتب عنوان الموضوع.',
            'content.required' => 'فضلاً اكتب محتوى الموضوع.',
            'image.image' => 'يمكنك رفع الصور فقط.',
        ];
    }
}
