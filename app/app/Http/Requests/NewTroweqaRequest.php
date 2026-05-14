<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request validation for creating a new «ترويقة» entry.
 *
 * Ensures that a title is provided and that a video file is uploaded. The
 * video must be a common video format (mp4, mov, avi, mkv, webm) and
 * cannot exceed 100MB by default. Adjust the `max` parameter if you
 * anticipate larger uploads or configure your php.ini accordingly.
 */
class NewTroweqaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // No special auth logic required; the panel middleware
        // already restricts access to authenticated administrators.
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
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska,video/webm|max:102400',
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'فضلاً أدخل اسم الحلقة.',
            'video.required' => 'فضلاً قم بتحميل ملف الفيديو.',
            'video.file' => 'يجب أن يكون الملف فيديو صالحاً.',
            'video.mimetypes' => 'أنواع الفيديو المسموح بها: mp4, mov, avi, mkv, webm.',
            'video.max' => 'حجم الملف كبير جداً. الرجاء رفع فيديو بحجم أقل من 100 ميغا بايت.',
        ];
    }
}
