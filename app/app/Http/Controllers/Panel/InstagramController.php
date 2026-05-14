<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewInstagramPostRequest;
use App\InstagramPost;
use Illuminate\Http\Request;

class InstagramController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = InstagramPost::orderBy('id', 'desc')->get();
        return view('panel.instagram.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('panel.instagram.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewInstagramPostRequest $request)
    {
        $data = [
            'url' => trim($request->url),
        ];

        // Instagram blocks embedding (X-Frame-Options), so we store a thumbnail
        // image (optional) and render our own card.
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('instagram', 'public');
            $data['image'] = $path;
        }

        InstagramPost::create($data);

        // Keep only latest 5 records.
        $idsToKeep = InstagramPost::orderBy('id', 'desc')->take(5)->pluck('id');
        InstagramPost::whereNotIn('id', $idsToKeep)->delete();

        return redirect()->route('instagram.index')->with('success', 'تمت إضافة رابط انستجرام بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = InstagramPost::findOrFail($id);
        $post->delete();
        return redirect()->route('instagram.index')->with('success', 'تم حذف الرابط بنجاح.');
    }
}
