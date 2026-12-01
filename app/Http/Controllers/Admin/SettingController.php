<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'projectTitle' => SiteSetting::valueFor('project_title', 'Doctor Assessment'),
            'favicon' => SiteSetting::valueFor('favicon'),
            'loginImage' => SiteSetting::valueFor('login_image'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_title' => ['required', 'string', 'max:100'],
            'favicon' => ['nullable', 'image', 'mimes:ico,png,jpg,jpeg,webp', 'max:2048'],
            'login_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ]);

        SiteSetting::put('project_title', $data['project_title']);
        $this->saveUpload($request, 'favicon');
        $this->saveUpload($request, 'login_image');

        return back()->with('success', 'Site settings updated successfully.');
    }

    private function saveUpload(Request $request, string $key): void
    {
        if (! $request->hasFile($key)) {
            return;
        }

        $oldPath = SiteSetting::valueFor($key);
        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        SiteSetting::put($key, $request->file($key)->store('site', 'public'));
    }
}
