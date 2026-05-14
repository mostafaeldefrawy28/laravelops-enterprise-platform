<?php

namespace App\Http\Controllers\Panel;

use App\Catagory;
use App\Content;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\NewContentRequest;
use App\Images;
use Illuminate\Support\Facades\Storage;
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
        // Show a list of all content entries (e.g. works/books) in the control panel
        $contents = Content::orderBy('id', 'desc')->get();
        return view('panel.content.index', compact('contents'));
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
        /*
         * Build the data array for the Content model.  In addition to the original
         * fields (category, name, description, cover image), we now support:
         *   - purchase_link: optional URL for purchasing the book/work
         *   - read_link: optional URL for reading the book online
         *   - book_pdf: optional PDF file uploaded via the panel
         */

        // Handle cover image upload.  This is required by the NewContentRequest.
        $coverPath = Storage::disk('public')->putFile('content', $request->file('image'));

        $data = [
            'catagory'       => $request->catagory,
            'name'           => $request->name,
            'name_ar'        => $request->name_ar,
            'descreption'    => $request->descreption,
            'descreption_ar' => $request->descreption_ar,
            'image'          => $coverPath,

            // Store links if provided; otherwise the columns remain null.
            'purchase_link'  => $request->purchase_link,
            'read_link'   => $request->read_link,
        ];

        // If a PDF file was uploaded for reading, store it on the public disk and set
        // the book_pdf column.  We use the 'books' directory to distinguish these
        // files from cover and extra images.  When both read_link and book_pdf
        // are provided, the PDF will be used as the primary reading source.
        if ($request->hasFile('book_pdf')) {
            $data['book_pdf'] = Storage::disk('public')->putFile('books', $request->file('book_pdf'));
        }

        // Insert the content record and retrieve its ID so we can associate extra images.
        $contentId = Content::insertGetId($data);

        // Handle multiple extra images if provided.  These images are optional and will be
        // stored in the "images" directory on the public disk.
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                Images::insert([
                    'content' => $contentId,
                    'path'    => Storage::disk('public')->putFile('images', $image),
                ]);
            }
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
        // Delete a content record along with its associated images
        $content = Content::findOrFail($id);
        // delete main cover image
        if ($content->image) {
            Storage::disk('public')->delete($content->image);
        }
        // delete additional images
        $images = Images::where('content', $content->id)->get();
        foreach ($images as $image) {
            if ($image->path) {
                Storage::disk('public')->delete($image->path);
            }
            $image->delete();
        }
        $content->delete();
        return redirect()->route('content.index')->with('success', 'تم حذف المحتوى بنجاح.');
    }
}