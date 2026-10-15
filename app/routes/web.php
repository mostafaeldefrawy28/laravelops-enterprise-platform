<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Pages//
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
]);

Route::get('/', 'PageController@index');
Route::get('v/{id}','PageController@showBlog');
Route::get('blogs', 'PageController@blogs');
Route::get('view/{id}','PageController@view');
// Handle comment submissions for a specific blog post
Route::post('blog/{id}/comment', 'CommentController@store')->name('comment.store');
Route::get('visits','PageController@visits');
Route::get('portfolio','PageController@portfolio');
Route::get('news','PageController@news');

// Standalone page to view all Troweqa episodes
Route::get('troweqa','PageController@troweqa');

// Photo albums routes
Route::get('albums', 'PageController@albums');
Route::get('albums/{album}', 'PageController@album');

// Panel resource routes with custom names to simplify route() calls.
Route::middleware(['auth', 'can:manage-cms'])->group(function () {
Route::resource('panel/blog', 'Panel\\BlogController', [
    'names' => [
        'index'   => 'blog.index',
        'create'  => 'blog.create',
        'store'   => 'blog.store',
        'show'    => 'blog.show',
        'edit'    => 'blog.edit',
        'update'  => 'blog.update',
        'destroy' => 'blog.destroy',
    ],
]);
Route::resource('panel/content', 'Panel\\ContentController', [
    'names' => [
        'index'   => 'content.index',
        'create'  => 'content.create',
        'store'   => 'content.store',
        'show'    => 'content.show',
        'edit'    => 'content.edit',
        'update'  => 'content.update',
        'destroy' => 'content.destroy',
    ],
]);
Route::resource('panel/video', 'Panel\\VideoController', [
    'names' => [
        'index'   => 'video.index',
        'create'  => 'video.create',
        'store'   => 'video.store',
        'show'    => 'video.show',
        'edit'    => 'video.edit',
        'update'  => 'video.update',
        'destroy' => 'video.destroy',
    ],
]);

// Troweqa episodes management
Route::resource('panel/troweqa', 'Panel\\TroweqaController', [
    'names' => [
        'index'   => 'troweqa.index',
        'create'  => 'troweqa.create',
        'store'   => 'troweqa.store',
        'show'    => 'troweqa.show',
        'edit'    => 'troweqa.edit',
        'update'  => 'troweqa.update',
        'destroy' => 'troweqa.destroy',
    ],
]);

// Albums (folders) management
Route::resource('panel/album', 'Panel\\AlbumController', [
    'names' => [
        'index'   => 'album.index',
        'create'  => 'album.create',
        'store'   => 'album.store',
        'show'    => 'album.show',
        'edit'    => 'album.edit',
        'update'  => 'album.update',
        'destroy' => 'album.destroy',
    ],
]);

// Photos management
Route::resource('panel/photo', 'Panel\\PhotoController', [
    'names' => [
        'index'   => 'photo.index',
        'create'  => 'photo.create',
        'store'   => 'photo.store',
        'show'    => 'photo.show',
        'edit'    => 'photo.edit',
        'update'  => 'photo.update',
        'destroy' => 'photo.destroy',
    ],
]);

// Instagram links for "Latest News" page (managed from the panel)
Route::resource('panel/instagram', 'Panel\\InstagramController', [
    'names' => [
        'index'   => 'instagram.index',
        'create'  => 'instagram.create',
        'store'   => 'instagram.store',
        'destroy' => 'instagram.destroy',
    ],
]);

// X (Twitter) tweet links for the Latest News page (managed from the panel)
Route::resource('panel/twitter', 'Panel\\TwitterController', [
    'names' => [
        'index'   => 'twitter.index',
        'create'  => 'twitter.create',
        'store'   => 'twitter.store',
        'destroy' => 'twitter.destroy',
    ]
]);

// X (Twitter) timeline link for the Latest News page
Route::get('panel/social', 'Panel\\SocialSettingsController@edit')->name('social.edit');
Route::post('panel/social', 'Panel\\SocialSettingsController@update')->name('social.update');
Route::resource('panel', 'Panel\\PanelController');
});

Route::get('lang/{lang}', 'LocaleController@Locale');

// ----------------------------------------------------------------------
// Contact form route
//
// This POST endpoint handles submissions from the contact form on the
// frontend.  When a visitor fills out the contact form a simple email
// is dispatched to the configured recipient.  No messages are stored
// in the database.  See App\Http\Controllers\ContactController for
// implementation details.
use App\Http\Controllers\ContactController;
Route::post('contact', [ContactController::class, 'send'])->name('contact.send');

// There are no admin routes for contact messages because the new form
// sends emails directly and does not persist any data.

