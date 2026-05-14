<?php

namespace App\Http\Controllers;

use App\Blogs;
use App\Catagory;
use App\Content;
use App\Images;
use App\Videos;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(){
        return view('pages.home',[
            'blogs' => Blogs::take(3)->get(),
            'portfolio' => Catagory::where('catagory',1)->get(),
            'videos' => Videos::take(3)->get(),
            'contents' => Content::get(),
        ]);
    }

    public function blogs(){
        return view('pages.blogs',[
            'blogs' => Blogs::get(),
        ]);
    }

    public function showBlog($id){
        return view('pages.blog',[
            'blog' => Blogs::find($id),
            'twoBlogs' => Blogs::take(2)->inRandomOrder()->get(),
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
        return view('pages.portfolio',[
            'contents' => Content::get(),
            'catagories' => Catagory::where('catagory',1)->get(),
            'videos' => Videos::get(),
        ]);
    }
}