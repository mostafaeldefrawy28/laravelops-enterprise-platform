<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

/**
 * Handle incoming contact form submissions.
 *
 * This controller validates the form data provided by a visitor on the contact
 * form, then persists it to the database for later review.  Any
 * validation errors are automatically redirected back to the previous
 * page with input and error messages.
 */
class ContactController extends Controller
{
    /**
     * Handle an incoming contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request)
    {
        // Merge legacy prefixed form fields (f_name, f_email, f_phone, f_message)
        // into a unified array.  Older versions of the site used the prefix
        // "f_" on inputs.  These fallbacks ensure both versions are
        // accepted without breaking validation.
        $mergedRequest = [
            'name'    => $request->input('name', $request->input('f_name')),
            'email'   => $request->input('email', $request->input('f_email')),
            'phone'   => $request->input('phone', $request->input('f_phone')),
            'message' => $request->input('message', $request->input('f_message')),
        ];

        // Validate the merged data.  Name is optional; the other fields are
        // required.  We validate the merged values rather than the raw
        // request so that prefixed fields are accepted.
        $data = validator($mergedRequest, [
            'name'    => ['nullable', 'string', 'max:255'],
            'email'   => ['required', 'string', 'email', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string'],
        ])->validate();

        // Determine the recipient address.  Prefer the MAIL_CONTACT_RECIPIENT
        // environment value via the config helper if defined, otherwise fall
        // back to the default from address configured for the app.  We avoid
        // using env() directly here because env variables are not available
        // when configuration is cached.
        $recipient = config('mail.contact_recipient');
        if (empty($recipient)) {
            $recipient = config('mail.from.address');
        }

        // Compose and send the email.  A dedicated view lives in
        // resources/views/emails/contact.blade.php which receives the
        // validated $data array.  If anything goes wrong during the
        // mail transaction we log the exception and show the user a
        // generic error message.  We deliberately avoid returning the
        // exception message to the user to prevent leaking sensitive
        // details about the mail server configuration.
        try {
            Mail::send('emails.contact', ['data' => $data], function ($message) use ($data, $recipient) {
                $subjectName = $data['name'] ?: 'مستخدم';
                $message->to($recipient)
                        ->subject('رسالة جديدة من ' . $subjectName);
            });
        } catch (\Throwable $e) {
            \Log::error('Contact form email failed: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء إرسال رسالتك. يرجى المحاولة مرة أخرى لاحقاً.');
        }

        // Redirect back with a success flash message for the user.  We use
        // a straightforward human‑readable Arabic message rather than a
        // missing translation key.
        return back()->with('success', 'تم إرسال رسالتك بنجاح.');
    }
}