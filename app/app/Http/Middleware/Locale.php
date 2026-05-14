<?php

namespace App\Http\Middleware;

use Closure;
use App;
class Locale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        if (!session()->has('locale')) {
            $lang = session(['locale' => 'ar']);
            App::setLocale($lang);
            return $next($request);
        } else {
            $lang = session('locale');
            App::setLocale($lang);
            return $next($request);
        }
    }
}
