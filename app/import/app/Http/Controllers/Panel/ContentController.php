<?php

namespace App\Http\Controllers\Panel;

use App\Catagory;
use App\Content;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\NewContentRequest;
use App\Images;
use Storage;
use App;

class ContentController extends Controller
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
            return view('panel.content.create',[
                'catagories' => Catagory::select('id','name as name')->wherenull('catagory')->get(),
                'subcatagories' => Catagory::select('id','name as name')->wherenotnull('catagory')->get(),
            ]);
        }
        elseif(App::isLocale('ar')){
            return view('panel.content.create',[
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
    public function store(NewContentRequest $request)
    {
        if($request->has('image') && $request->has('images')){
           $id = Content::insertGetId([
                'catagory' => $request->catagory,
                'name' => $request->name,
                'name_ar' => $request->name_ar,
                'descreption' => $request->descreption,
                'descreption_ar' => $request->descreption_ar,
                'image' => Storage::disk('public')->putFile('content', $request->file('image'))
            ]);

            foreach ($request->file('images') as $image) {
                Images::insert([
                    'content' => $id,
                    'path' =>  Storage::disk('public')->putFile('images', $image),
                ]);
            } 
        }
        else{
            $id = Content::insert([
                'catagory' => $request->catagory,
                'name' => $request->name,
                'name_ar' => $request->name_ar,
                'descreption' => $request->descreption,
                'descreption_ar' => $request->descreption_ar,
                'image' => Storage::disk('public')->putFile('content', $request->file('image'))
            ]);
        }
        return redirect()->back()->withSuccess('تمت الإضافة بنجاح.');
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