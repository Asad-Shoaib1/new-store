<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSetting;
use Illuminate\Http\Request;

class HeroSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.hero-settings', ['hero' => HeroSetting::findOrFail(1)]);
    }

    public function update(Request $request)
    {
        $mediaUrl = function ($attribute, $value, $fail) {
            if (! preg_match('~^/media/hero/[a-zA-Z0-9._-]+$~', $value)
                && (! filter_var($value, FILTER_VALIDATE_URL) || ! in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true))) {
                $fail('Use a direct HTTP or HTTPS media URL, or upload a file.');
            }
        };
        $data = $request->validate([
            'video_url' => ['nullable', 'string', 'max:2000', $mediaUrl],
            'poster_url' => ['nullable', 'string', 'max:2000', $mediaUrl],
            'video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:256000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'enabled' => ['nullable', 'boolean'],
            'height' => ['required', 'integer', 'min:30', 'max:100'],
        ]);

        if ($request->boolean('enabled') && empty($data['video_url']) && ! $request->hasFile('video')) {
            return back()->withErrors(['video_url' => 'Upload a video or enter its direct URL to enable playback.'])->withInput();
        }

        foreach (['video', 'poster'] as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('hero', 'media');
                $data[$field.'_url'] = '/media/'.$path;
            }
            unset($data[$field]);
        }
        $data['enabled'] = $request->boolean('enabled');
        HeroSetting::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.hero')->with('success', 'Homepage video settings saved.');
    }
}
