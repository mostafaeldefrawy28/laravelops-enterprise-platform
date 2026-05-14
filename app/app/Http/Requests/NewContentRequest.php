<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewContentRequest extends FormRequest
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
            // Title of the work/book in the default language.
            'name'          => 'required',

            // Description in the default language.  Even when a book link or PDF is provided,
            // a description is still required so visitors know what the book is about.
            'descreption'   => 'required',

            // Cover image / main photo is mandatory.  Images are limited to 2MB.
            'image'         => 'required|image|max:2048',

            // Optional: URL to purchase the book.  Must be a valid URL when provided.
            'purchase_link' => 'nullable|url',

            // Optional: URL to read the book online.  Must be a valid URL when provided.
            'read_link'  => 'nullable|url',

            // Optional: PDF file of the book.  Accept only PDF files up to 20MB.  Note
            // that either a read_link or book_pdf may be provided, but both are
            // optional.
            'book_pdf'   => 'nullable|file|mimes:pdf|max:20480',
        ];
    }
}
