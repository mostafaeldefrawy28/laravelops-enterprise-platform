<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable that encapsulates the visitor's contact form submission.
 *
 * When a user submits the contact form on the website, this class builds
 * a nicely formatted email containing their details. The email template
 * can be customised at resources/views/emails/contact_form.blade.php to
 * adjust the appearance. All values passed into the constructor are
 * exposed to the view via the public $data property.
 */
class ContactFormSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The validated contact form data.
     *
     * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     *
     * @param  array  $data  The validated contact form data
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            // Set a descriptive subject for the incoming message.  You can
            // customise this string or load it from your translation files.
            ->subject('رسالة تواصل جديدة')
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->markdown('emails.contact_form')
            ->with(['data' => $this->data]);
    }
}