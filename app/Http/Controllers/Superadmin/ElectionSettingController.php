<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\Vote;
use App\Support\DualTime;
use App\Support\ElectionResult;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ElectionSettingController extends Controller
{
    public function edit(): View
    {
        return view('superadmin.settings', [
            'settings' => ElectionSetting::currentFresh(),
            'elections' => ElectionSetting::query()
                ->withCount(['candidates', 'votes'])
                ->latest('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $election = ElectionSetting::create([
            'election_title' => $data['election_title'],
            'description' => $data['description'] ?? null,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'is_active' => false,
            'show_live_results' => $request->has('show_live_results')
                ? $request->boolean('show_live_results')
                : true,
        ]);

        AuditLog::record('election.create', "Membuat pemilihan baru: {$election->election_title}.");

        return redirect()->route('superadmin.settings.edit')
            ->with('status', "Pemilihan \"{$election->election_title}\" dibuat. Tambahkan kandidat lalu aktifkan.");
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $settings = ElectionSetting::currentFresh();
        $activate = $request->boolean('is_active');

        DB::transaction(function () use ($settings, $data, $request, $activate) {
            if ($activate) {
                // Hanya satu pemilihan yang boleh berjalan pada satu waktu.
                ElectionSetting::query()->whereKeyNot($settings->id)->update(['is_active' => false]);
            }

            $payload = [
                'election_title' => $data['election_title'],
                'description' => $data['description'] ?? null,
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'is_active' => $activate,
                'show_live_results' => $request->boolean('show_live_results'),
            ];

            if ($request->boolean('reopen_election') && ! $settings->allVotersHaveVoted()) {
                $payload['ended_early_at'] = null;
            }

            $settings->update($payload);
        });

        ElectionSetting::clearCache($settings->id);
        ElectionResult::clearCache($settings->id);
        AuditLog::record('settings.update', "Memperbarui konfigurasi pemilihan: {$settings->election_title}.");

        return back()->with('status', 'Konfigurasi pemilihan berhasil disimpan.');
    }

    public function activate(ElectionSetting $election): RedirectResponse
    {
        if (! $election->candidates()->exists()) {
            return back()->withErrors([
                'election' => "Pemilihan \"{$election->election_title}\" belum memiliki kandidat.",
            ]);
        }

        DB::transaction(function () use ($election) {
            ElectionSetting::query()->whereKeyNot($election->id)->update(['is_active' => false]);
            $election->update([
                'is_active' => true,
                'show_live_results' => true,
            ]);
        });

        ElectionSetting::clearCache($election->id);
        ElectionResult::clearCache($election->id);
        AuditLog::record('election.activate', "Mengaktifkan pemilihan: {$election->election_title}.");

        return back()->with('status', "Pemilihan \"{$election->election_title}\" sekarang aktif.");
    }

    public function endNow(ElectionSetting $election): RedirectResponse
    {
        if (! $election->is_active) {
            return back()->withErrors([
                'election' => "Pemilihan \"{$election->election_title}\" sedang tidak aktif.",
            ]);
        }

        if ($election->state() === 'ended') {
            return back()->with('status', "Pemilihan \"{$election->election_title}\" sudah berstatus Selesai.");
        }

        $election->forceFill(['ended_early_at' => now()])->save();

        ElectionSetting::clearCache($election->id);
        ElectionResult::clearCache($election->id);
        AuditLog::record('election.end_now', "Mengakhiri pemilihan lebih awal: {$election->election_title}.");

        return back()->with('status', "Pemilihan \"{$election->election_title}\" diakhiri. Konfirmasi hasil persentase kini tersedia di Dasbor.");
    }

    public function deactivate(ElectionSetting $election): RedirectResponse
    {
        if (! $election->is_active) {
            return back()->with('status', "Pemilihan \"{$election->election_title}\" sudah nonaktif.");
        }

        $election->update(['is_active' => false]);

        ElectionSetting::clearCache($election->id);
        ElectionResult::clearCache($election->id);
        AuditLog::record('election.deactivate', "Menonaktifkan sementara pemilihan: {$election->election_title}.");

        return back()->with('status', "Pemilihan \"{$election->election_title}\" dinonaktifkan sementara (status: Ditutup).");
    }

    public function destroy(ElectionSetting $election): RedirectResponse
    {
        if ($election->is_active) {
            return back()->withErrors([
                'election' => 'Nonaktifkan pemilihan ini sebelum menghapusnya.',
            ]);
        }

        if ($election->votes()->exists()) {
            return back()->withErrors([
                'election' => 'Pemilihan yang sudah memiliki suara tidak dapat dihapus. Biarkan sebagai arsip.',
            ]);
        }

        foreach ($election->candidates()->get() as $candidate) {
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
        }

        $title = $election->election_title;
        $election->delete();

        AuditLog::record('election.delete', "Menghapus pemilihan kosong: {$title}.");

        return back()->with('status', "Pemilihan \"{$title}\" dihapus.");
    }

    public function resetData(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.current_password' => 'Kata sandi yang Anda masukkan salah.',
        ], [
            'password' => 'kata sandi',
        ]);

        $settings = ElectionSetting::currentFresh();

        $deletedVotes = DB::transaction(function () use ($settings) {
            $count = Vote::query()->where('election_id', $settings->id)->count();

            Vote::query()->where('election_id', $settings->id)->delete();
            DB::table('election_user')->where('election_id', $settings->id)->delete();

            $settings->forceFill([
                'ended_early_at' => null,
                'results_confirmed_at' => null,
                'results_confirmed_by' => null,
                'results_calculation_mode' => null,
                'results_denominator' => null,
                'results_note' => null,
                'official_percentages' => null,
            ])->save();

            return $count;
        });

        ElectionResult::clearCache($settings->id);
        ElectionSetting::clearCache($settings->id);

        AuditLog::record(
            'election.reset',
            "Menghapus {$deletedVotes} suara dan mereset status pemilih pada pemilihan {$settings->election_title}."
        );

        return back()->with('status', "Data pemilihan \"{$settings->election_title}\" direset. {$deletedVotes} suara dihapus.");
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'election_title' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string', 'max:2000'],
            'input_timezone' => ['nullable', Rule::in([DualTime::TZ_TURKEY, DualTime::TZ_INDONESIA])],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'is_active' => ['nullable', 'boolean'],
            'show_live_results' => ['nullable', 'boolean'],
        ], [], [
            'election_title' => 'judul pemilihan',
            'description' => 'deskripsi',
            'input_timezone' => 'zona waktu input',
            'start_time' => 'waktu mulai',
            'end_time' => 'waktu selesai',
        ]);

        $inputTimezone = $data['input_timezone'] ?? DualTime::TZ_TURKEY;
        $appTimezone = (string) config('app.timezone', DualTime::TZ_TURKEY);

        $data['start_time'] = Carbon::parse($data['start_time'], $inputTimezone)->timezone($appTimezone);
        $data['end_time'] = Carbon::parse($data['end_time'], $inputTimezone)->timezone($appTimezone);

        return $data;
    }
}
