<?php

namespace App\Http\Controllers;

use App\Blogs;
use App\Catagory;
use App\Content;
use App\Images;
use App\Videos;
use App\Troweqa;
use App\InstagramPost;
use App\SocialSetting;
use App\TwitterPost;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(){
        // Fetch latest 6 Troweqa episodes for the home page.  Limiting
        // to 6 keeps the home page concise while still allowing users to
        // preview the new "ترويقة" section.  The full list of episodes
        // is available via the portfolio page and the dedicated /troweqa
        // route.
        $troweqasHome = Troweqa::orderBy('id', 'desc')->take(6)->get();
        $hasMoreTroweqas = Troweqa::count() > 6;

        return view('pages.home', [
            'blogs'      => Blogs::take(3)->get(),
            'portfolio'  => Catagory::where('catagory', 1)->get(),
            'videos'     => Videos::take(2)->get(),
            'contents'   => Content::take(2)->get(),
            'troweqas'   => $troweqasHome,
            // flag to indicate there are more than 6 episodes
            'moreTroweqas' => $hasMoreTroweqas,
        ]);
    }

    public function blogs(){
        return view('pages.blogs',[
            'blogs' => Blogs::get(),
        ]);
    }

    public function showBlog($id){
        // Fetch the requested blog along with two random other posts for
        // the "read more" section.  Also retrieve any comments associated
        // with this blog so they can be displayed below the content.
        return view('pages.blog', [
            'blog'     => Blogs::find($id),
            'twoBlogs' => Blogs::take(2)->inRandomOrder()->get(),
            'comments' => \App\Comment::where('blog_id', $id)
                ->orderBy('created_at', 'desc')
                ->get(),
        ]);
    }

    public function view($id){
        return view('pages.view',[
            'data' => Content::find($id),
            'images' => Images::where('content',$id)->get(),
        ]);
    }

    public function visits(){
        return view('pages.visits');
    }

    public function portfolio(){
        return view('pages.portfolio', [
            'contents'    => Content::get(),
            'catagories'  => Catagory::where('catagory', 1)->get(),
            'videos'      => Videos::get(),
            // Pass all episodes so the portfolio page can filter and display them
            'troweqas'    => Troweqa::orderBy('id', 'desc')->get(),
        ]);
    }

    /**
     * Display all Troweqa episodes on a standalone page.
     *
     * While the portfolio page includes a Troweqa section, this dedicated
     * endpoint allows linking directly to the Troweqa page if desired.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function troweqa(){
        return view('pages.troweqa', [
            'troweqas' => Troweqa::orderBy('id','desc')->get(),
        ]);
    }

    public function news(){
        return view('pages.news',[
            // Latest 5 Instagram post URLs (added from the control panel)
            'instagramPosts' => InstagramPost::orderBy('id','desc')->take(5)->get(),
            // Latest 5 tweet URLs (added from the control panel)
            'twitterPosts' => TwitterPost::orderBy('id','desc')->take(5)->get(),
        ]);
    }

    /**
     * Display a listing of all photo albums.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function albums()
    {
        $albums = \App\Album::with('photos')->orderBy('id','desc')->get();
        return view('pages.albums', compact('albums'));
    }

    /**
     * Display a single album with its photos.
     *
     * @param \App\Album $album
     * @return \Illuminate\Contracts\View\View
     */
    public function album(\App\Album $album)
    {
        // load photos
        $photos = $album->photos()->orderBy('id','desc')->get();
        return view('pages.album', compact('album', 'photos'));
    }
}