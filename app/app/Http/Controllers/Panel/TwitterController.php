<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewTwitterPostRequest;
use App\TwitterPost;

class TwitterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = TwitterPost::orderBy('id', 'desc')->get();
        return view('panel.twitter.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('panel.twitter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewTwitterPostRequest $request)
    {
        TwitterPost::create([
            'url' => trim($request->url),
        ]);

        // Keep only latest 5 records.
        $idsToKeep = TwitterPost::orderBy('id', 'desc')->take(5)->pluck('id');
        TwitterPost::whereNotIn('id', $idsToKeep)->delete();

        return redirect()->route('twitter.index')->with('success', 'تمت إضافة رابط تويتر بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = TwitterPost::findOrFail($id);
        $post->delete();
        return redirect()->route('twitter.index')->with('success', 'تم حذف الرابط بنجاح.');
    }
}
