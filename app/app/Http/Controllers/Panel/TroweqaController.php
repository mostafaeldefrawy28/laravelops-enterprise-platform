<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Troweqa;
use App\Http\Requests\NewTroweqaRequest;

/**
 * Controller to manage «ترويقة» episodes from the control panel.
 *
 * Administrators can view all uploaded episodes, add new ones, and delete
 * existing records. Uploaded videos are stored on the public disk under
 * a dedicated directory and removed from storage when the record is
 * deleted.
 */
class TroweqaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $troweqas = Troweqa::orderBy('id', 'desc')->get();
        return view('panel.troweqa.index', compact('troweqas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('panel.troweqa.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\NewTroweqaRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NewTroweqaRequest $request)
    {
        // Retrieve the uploaded file
        $file = $request->file('video');
        // Generate a unique filename preserving the original extension
        $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
        // Store the file on the public disk within the troweqa directory
        $path = $file->storeAs('troweqa', $filename, 'public');

        // Create the database record
        Troweqa::create([
            'title' => $request->input('title'),
            'video' => $path,
        ]);

        return redirect()->route('troweqa.index')->with('success', 'تم إضافة الحلقة بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $troweqa = Troweqa::findOrFail($id);
        // Delete video file if exists
        if (isset($troweqa->video) && Storage::disk('public')->exists($troweqa->video)) {
            Storage::disk('public')->delete($troweqa->video);
        }
        $troweqa->delete();
        return redirect()->route('troweqa.index')->with('success', 'تم حذف الحلقة بنجاح.');
    }
}
