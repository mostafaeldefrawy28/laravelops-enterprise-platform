<?php

namespace App\Http\Controllers\Panel;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App;
use App\Catagory;
use App\Http\Requests\NewVideoRequest;
use App\Videos;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(App::isLocale('en')){
            return view('panel.video.create',[
                'catagories' => Catagory::select('id','name as name')->wherenull('catagory')->get(),
                'subcatagories' => Catagory::select('id','name as name')->wherenotnull('catagory')->get(),
            ]);
        }
        elseif(App::isLocale('ar')){
            return view('panel.video.create',[
                'catagories' => Catagory::select('id','name_ar as name')->wherenull('catagory')->get(),
                'subcatagories' => Catagory::select('id','name_ar as name')->wherenotnull('catagory')->get(),
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NewVideoRequest $request)
    {
        Videos::insert([
            'catagory' => $request->catagory,
            'url' => 'https://www.youtube.com/embed/'.$request->url
        ]);

        return redirect()->back()->withSuccess("تم اضافة الفيديو بنجاح.");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
