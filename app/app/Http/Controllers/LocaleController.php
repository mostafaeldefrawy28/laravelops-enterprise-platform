<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
   public function Locale($lang){
       session(['locale' => $lang]);
        return redirect()->back();
   }
}
