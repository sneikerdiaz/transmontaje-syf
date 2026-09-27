<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentManagementController extends Controller
{
    public function edit(): View
    {
        $content = SiteContent::query()->firstOrCreate(
            ['id' => 1],
            SiteContent::defaults(),
        );

        return view('content.edit', compact('content'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mission' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'twitter_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
        ]);

        $content = SiteContent::query()->firstOrCreate(
            ['id' => 1],
            SiteContent::defaults(),
        );

        $payload = [
            'mission' => trim($validated['mission']),
            'vision' => trim($validated['vision']),
            'contact_email' => $validated['contact_email'] ?? '',
            'contact_phone' => $validated['contact_phone'] ?? '',
            'facebook_url' => $validated['facebook_url'] ?? '',
            'twitter_url' => $validated['twitter_url'] ?? '',
            'instagram_url' => $validated['instagram_url'] ?? '',
            'youtube_url' => $validated['youtube_url'] ?? '',
        ];

        if ($request->hasFile('logo')) {
            if ($content->logo_path && Storage::disk('public')->exists($content->logo_path)) {
                Storage::disk('public')->delete($content->logo_path);
            }

            $payload['logo_path'] = $request->file('logo')->store('branding', 'public');
        }

        $content->update($payload);

        return redirect()
            ->route('content-management.edit')
            ->with('status', 'Contenido actualizado correctamente.');
    }
}
