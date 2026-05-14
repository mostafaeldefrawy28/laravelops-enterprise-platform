<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

/**
 * Handle administrative contact messages.
 *
 * This controller allows administrators to view incoming contact
 * messages submitted via the public contact form.  Messages can be
 * listed and deleted.  Viewing a single message simply displays the
 * message details on its own page.  All actions are guarded by the
 * auth middleware configured on the panel routes.
 */
class ContactMessageController extends Controller
{
    /**
     * Display a listing of the contact messages.
     *
     * Messages are ordered by newest first.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $messages = ContactMessage::orderByDesc('created_at')->paginate(20);
        return view('panel.contact.index', compact('messages'));
    }

    /**
     * Display the specified contact message.
     *
     * @param  \App\Models\ContactMessage  $contactMessage
     * @return \Illuminate\View\View
     */
    public function show(ContactMessage $contactMessage)
    {
        return view('panel.contact.show', compact('contactMessage'));
    }

    /**
     * Remove the specified contact message from storage.
     *
     * @param  \App\Models\ContactMessage  $contactMessage
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();
        return redirect()->route('contact.index')->with('success', 'تم حذف الرسالة بنجاح');
    }
}