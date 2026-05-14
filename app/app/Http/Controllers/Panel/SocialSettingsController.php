<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\SocialSetting;
use Illuminate\Http\Request;

class SocialSettingsController extends Controller
{
    public function edit()
    {
        $settings = SocialSetting::first() ?: SocialSetting::create([
            'twitter_timeline_url' => 'https://twitter.com/Sa1_Gar1',
        ]);

        return view('panel.social.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'twitter_timeline_url' => ['nullable', 'url', 'max:2000'],
        ], [
            'twitter_timeline_url.url' => 'الرابط غير صحيح.',
        ]);

        $settings = SocialSetting::first() ?: SocialSetting::create();
        $settings->twitter_timeline_url = $request->twitter_timeline_url ? trim($request->twitter_timeline_url) : null;
        $settings->save();

        return redirect()->route('social.edit')->with('success', 'تم حفظ إعدادات آخر الأخبار.');
    }
}
