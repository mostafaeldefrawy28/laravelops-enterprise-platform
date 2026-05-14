<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewTwitterPostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'url' => ['required', 'url', 'max:2000'],
        ];
    }

    public function messages()
    {
        return [
            'url.required' => 'فضلاً ضع رابط التويته.',
            'url.url'      => 'الرابط غير صحيح.',
        ];
    }
}
