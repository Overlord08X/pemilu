<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.site-settings', [
            'site' => SiteSetting::currentFresh(),
            'election' => ElectionSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'voter_login_subtitle' => ['required', 'string', 'max:255'],
            'voter_login_note' => ['required', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ], [], [
            'site_name' => 'nama situs',
            'voter_login_subtitle' => 'subjudul halaman pemilih',
            'voter_login_note' => 'catatan bantuan pemilih',
            'logo' => 'logo situs',
        ]);

        $site = SiteSetting::currentFresh();
        $oldLogo = $site->logo_path;

        $payload = [
            'site_name' => $data['site_name'],
            'voter_login_subtitle' => $data['voter_login_subtitle'],
            'voter_login_note' => $data['voter_login_note'],
        ];

        $logoToDelete = null;

        if ($request->hasFile('logo')) {
            $payload['logo_path'] = $request->file('logo')->store('site', 'public');
            $logoToDelete = $oldLogo;
        } elseif ($request->boolean('remove_logo') && $oldLogo) {
            $payload['logo_path'] = null;
            $logoToDelete = $oldLogo;
        }

        $site->update($payload);

        if ($logoToDelete && $logoToDelete !== $site->logo_path) {
            Storage::disk('public')->delete($logoToDelete);
        }

        SiteSetting::clearCache();
        AuditLog::record('site_settings.update', "Memperbarui tampilan situs: {$site->site_name}.");

        return back()->with('status', 'Tampilan situs berhasil diperbarui.');
    }
}
