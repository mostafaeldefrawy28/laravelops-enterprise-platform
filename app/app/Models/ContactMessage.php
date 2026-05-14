<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * ContactMessage represents a message submitted through the public
 * contact form.  It stores the sender's name, email, phone number and
 * the text of their message.  Messages are displayed in the admin panel
 * under the "Contact Us" section.
 */
class ContactMessage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
    ];
}