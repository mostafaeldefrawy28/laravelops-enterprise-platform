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
Route::get('/', 'PageController@index');
Route::get('v/{id}','PageController@showBlog');
Route::get('blogs', 'PageController@blogs');
Route::get('view/{id}','PageController@view');
Route::get('visits','PageController@visits');
Route::get('portfolio','PageController@portfolio');

//Panel//
Route::resource('panel/blog', 'Panel\BlogController');
Route::resource('panel/content', 'Panel\ContentController');
Route::resource('panel/video', 'Panel\VideoController');
Route::resource('panel', 'Panel\PanelController');
Route::get('lang/{lang}', 'LocaleController@Locale');
Route::post('/contact/send', [\App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');



