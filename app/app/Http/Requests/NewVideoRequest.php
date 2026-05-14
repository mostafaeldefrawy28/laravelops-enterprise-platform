<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewVideoRequest extends FormRequest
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
            'catagory' => 'required',
            'url' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'catagory.required' => 'فضلا اختر التصنيف',
            'url.required' => 'فضلا أدخل الرابط.',
        ];
    }
}
