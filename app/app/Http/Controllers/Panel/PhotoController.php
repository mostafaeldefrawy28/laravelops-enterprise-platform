<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Album;
use App\Photo;

/**
 * Controller to manage photos within albums from the control panel.
 */
class PhotoController extends Controller
{
    /**
     * Display a listing of the photos.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $photos = Photo::with('album')->orderBy('id', 'desc')->get();
        return view('panel.photo.index', compact('photos'));
    }

    /**
     * Show the form for creating a new photo.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $albums = Album::orderBy('id', 'desc')->get();
        return view('panel.photo.create', compact('albums'));
    }

    /**
     * Store a newly created photo in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'nullable|string|max:255',
            'album_id' => 'nullable|exists:albums,id',
            'new_album' => 'nullable|string|max:255',
        ]);

        // Determine album: existing or new
        if ($request->filled('new_album')) {
            $album = Album::create(['name' => $request->new_album]);
            $albumId = $album->id;
        } else {
            $albumId = $request->album_id;
        }

        // Store the uploaded image under a folder named by its album
        $file = $request->file('image');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('albums/' . $albumId, $filename, 'public');

        Photo::create([
            'album_id' => $albumId,
            'title'    => $request->title,
            'image'    => $path,
        ]);

        return redirect()->route('photo.index')->with('success', 'تم إضافة الصورة بنجاح.');
    }

    /**
     * Remove the specified photo from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);
        // Delete image file
        if ($photo->image && Storage::disk('public')->exists($photo->image)) {
            Storage::disk('public')->delete($photo->image);
        }
        $photo->delete();
        return redirect()->back()->with('success', 'تم حذف الصورة بنجاح.');
    }
}