<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewInstagramPostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'url' => ['required', 'url', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages()
    {
        return [
            'url.required' => 'فضلاً ضع رابط منشور انستجرام.',
            'url.url'      => 'الرابط غير صحيح.',
            'image.image'  => 'الملف المرفوع يجب أن يكون صورة.',
            'image.mimes'  => 'الصورة يجب أن تكون بصيغة JPG أو PNG أو WEBP.',
            'image.max'    => 'حجم الصورة كبير (الحد 4MB).',
        ];
    }
}
