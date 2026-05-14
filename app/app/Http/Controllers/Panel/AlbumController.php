<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Album;

/**
 * Controller to manage photo albums (folders) from the control panel.
 */
class AlbumController extends Controller
{
    /**
     * Display a listing of the albums.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $albums = Album::orderBy('id', 'desc')->get();
        return view('panel.album.index', compact('albums'));
    }

    /**
     * Show the form for creating a new album.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('panel.album.create');
    }

    /**
     * Store a newly created album in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Album::create([
            'name' => $request->name,
        ]);
        return redirect()->route('album.index')->with('success', 'تم إضافة الألبوم بنجاح.');
    }

    /**
     * Remove the specified album from storage.
     * Deleting an album cascades to its photos via foreign key.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        $album->delete();
        return redirect()->back()->with('success', 'تم حذف الألبوم بنجاح.');
    }
}