<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendVoterTokenJob;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use App\Support\DualTime;
use App\Support\ElectionResult;
use App\Support\VoterXlsxExporter;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class VoterController extends Controller
{
    public const PER_PAGE_OPTIONS = ['5', '10', '25', '50', '100', 'all'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $emailStatus = (string) $request->query('email_status');
        if (! in_array($emailStatus, ['', 'ada', 'belum'], true)) {
            $emailStatus = '';
        }

        $status = (string) $request->query('status');
        if (! in_array($status, ['', 'sudah', 'belum'], true)) {
            $status = '';
        }

        $perPage = (string) $request->query('per_page', '10');
        if (! in_array($perPage, self::PER_PAGE_OPTIONS, true)) {
            $perPage = '10';
        }

        $election = ElectionSetting::current();

        $summaryRow = User::query()
            ->where('role', User::ROLE_USER)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN identifier IS NOT NULL AND identifier != '' THEN 1 ELSE 0 END) as with_email")
            ->first();

        $totalCount = (int) ($summaryRow->total ?? 0);
        $withEmailCount = (int) ($summaryRow->with_email ?? 0);
        $stats = [
            'total' => $totalCount,
            'with_email' => $withEmailCount,
            'without_email' => max(0, $totalCount - $withEmailCount),
        ];

        $query = User::query()
            ->where('role', User::ROLE_USER)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('identifier', 'like', "%{$search}%");
                });
            })
            ->when($emailStatus === 'ada', fn ($query) => $query
                ->whereNotNull('identifier')
                ->where('identifier', '!=', ''))
            ->when($emailStatus === 'belum', fn ($query) => $query
                ->where(function ($sub) {
                    $sub->whereNull('identifier')->orWhere('identifier', '');
                }))
            ->when($status === 'sudah', fn ($query) => $query->whereHas(
                'elections',
                fn ($relation) => $relation->whereKey($election->id)
            ))
            ->when($status === 'belum', fn ($query) => $query->whereDoesntHave(
                'elections',
                fn ($relation) => $relation->whereKey($election->id)
            ));

        $perPageCount = $perPage === 'all'
            ? max((clone $query)->count(), 1)
            : (int) $perPage;

        $voters = $query
            ->orderBy('name')
            ->paginate($perPageCount)
            ->withQueryString();

        // Status "sudah memilih" hanya bermakna untuk pemilihan yang sedang ditampilkan.
        $votedIds = $voters->pluck('id')->isEmpty()
            ? []
            : DB::table('election_user')
                ->where('election_id', $election->id)
                ->whereIn('user_id', $voters->pluck('id'))
                ->pluck('user_id')
                ->all();

        return view('admin.voters.index', compact(
            'voters',
            'search',
            'emailStatus',
            'status',
            'perPage',
            'stats',
            'election',
            'votedIds'
        ));
    }

    public function create(): View
    {
        return view('admin.voters.form', ['voter' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $voter = User::create([
            'name' => $data['name'],
            'identifier' => $data['identifier'],
            'role' => User::ROLE_USER,
            'token' => User::generateToken(),
        ]);

        $this->clearElectionCaches();
        AuditLog::record('voter.create', "Menambahkan pemilih {$voter->name}.");

        return redirect()->route('admin.voters.index')
            ->with('status', "Pemilih ditambahkan. Token: {$voter->token}");
    }

    public function edit(User $voter): View
    {
        abort_unless($voter->role === User::ROLE_USER, 404);

        return view('admin.voters.form', compact('voter'));
    }

    public function update(Request $request, User $voter): RedirectResponse
    {
        abort_unless($voter->role === User::ROLE_USER, 404);

        $data = $this->validated($request, $voter);

        $voter->update([
            'name' => $data['name'],
            'identifier' => $data['identifier'],
        ]);

        AuditLog::record('voter.update', "Memperbarui pemilih {$this->auditLabel($voter)}.");

        return redirect()->route('admin.voters.index')
            ->with('status', "Data pemilih {$voter->name} berhasil diperbarui.");
    }

    public function destroy(User $voter): RedirectResponse
    {
        abort_unless($voter->role === User::ROLE_USER, 404);

        if ($voter->elections()->exists()) {
            return back()->withErrors([
                'voter' => "Pemilih {$voter->name} sudah menggunakan hak pilih dan tidak dapat dihapus.",
            ]);
        }

        $label = $this->auditLabel($voter);
        $name = $voter->name;
        $voter->delete();

        $this->clearElectionCaches();
        AuditLog::record('voter.delete', "Menghapus pemilih {$label}.");

        return back()->with('status', "Pemilih {$name} berhasil dihapus.");
    }

    public function destroySelected(Request $request): RedirectResponse
    {
        $selectedIds = $this->validatedSelectedIds($request);

        return $this->deleteMatchingVoters(
            User::query()->where('role', User::ROLE_USER)->whereIn('id', $selectedIds),
            'voter.delete_selected',
            'pemilih terpilih'
        );
    }

    public function destroyAll(): RedirectResponse
    {
        return $this->deleteMatchingVoters(
            User::query()->where('role', User::ROLE_USER),
            'voter.delete_all',
            'seluruh pemilih'
        );
    }

    public function sendToken(User $voter): RedirectResponse
    {
        abort_unless($voter->role === User::ROLE_USER, 404);

        if (! $this->hasValidEmail($voter)) {
            return back()->withErrors([
                'email' => "Pemilih {$voter->name} belum memiliki alamat email yang valid.",
            ]);
        }

        $election = ElectionSetting::currentFresh();

        try {
            SendVoterTokenJob::deliverNow($voter, $election);
        } catch (Throwable $e) {
            Log::error('Gagal mengirim email token ke pemilih.', [
                'voter_id' => $voter->id,
                'email' => $voter->identifier,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'email' => "Gagal mengirim email ke {$voter->identifier}: {$e->getMessage()}",
            ]);
        }

        AuditLog::record('voter.send_token', "Mengirim email token ke {$this->auditLabel($voter)}.");

        return back()->with('status', "Email token berhasil dikirim ke {$voter->name} ({$voter->identifier}).");
    }

    public function sendSelectedTokens(Request $request): RedirectResponse
    {
        $selectedIds = $this->validatedSelectedIds($request);

        $selected = User::query()
            ->where('role', User::ROLE_USER)
            ->whereIn('id', $selectedIds)
            ->orderBy('name')
            ->get();

        $eligible = $selected->filter(fn (User $voter) => $this->hasValidEmail($voter))->values();
        $skipped = $selected->count() - $eligible->count();

        if ($eligible->isEmpty()) {
            return back()->withErrors([
                'email' => 'Tidak ada pemilih terpilih yang memiliki alamat email valid.',
            ]);
        }

        $election = ElectionSetting::currentFresh();

        // Kirim langsung untuk <= 10 pemilih agar admin mendapat umpan balik instan;
        // jumlah lebih besar diproses antrean Redis supaya permintaan HTTP tidak timeout.
        if ($eligible->count() <= 10) {
            $sent = 0;
            $failed = 0;

            foreach ($eligible as $voter) {
                try {
                    if (SendVoterTokenJob::deliverNow($voter, $election)) {
                        $sent++;
                    }
                } catch (Throwable $e) {
                    $failed++;
                    Log::error('Gagal mengirim email token terpilih.', [
                        'voter_id' => $voter->id,
                        'email' => $voter->identifier,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            AuditLog::record(
                'voter.send_selected_tokens',
                "Mengirim email token terpilih: {$sent} terkirim, {$failed} gagal, {$skipped} tanpa email valid."
            );

            if ($sent === 0 && $failed > 0) {
                return back()->withErrors([
                    'email' => "Gagal mengirim email token ({$failed} gagal). Periksa log server.",
                ]);
            }

            return back()->with(
                'status',
                $this->formatBatchStatus($sent, $failed, $skipped, false)
            );
        }

        foreach ($eligible as $voter) {
            SendVoterTokenJob::dispatch($voter->id, $election->id);
        }

        AuditLog::record(
            'voter.queue_selected_tokens',
            "Menjadwalkan pengiriman email token terpilih ke {$eligible->count()} pemilih ({$skipped} dilewati)."
        );

        return back()->with(
            'status',
            $this->formatBatchStatus($eligible->count(), 0, $skipped, true)
        );
    }

    public function sendAllTokens(): RedirectResponse
    {
        $voters = User::query()
            ->where('role', User::ROLE_USER)
            ->whereNotNull('identifier')
            ->where('identifier', '!=', '')
            ->get(['id', 'identifier']);

        $eligibleIds = $voters
            ->filter(fn (User $voter) => $this->hasValidEmail($voter))
            ->pluck('id')
            ->all();

        if ($eligibleIds === []) {
            return back()->withErrors([
                'email' => 'Belum ada pemilih dengan alamat email yang valid.',
            ]);
        }

        $election = ElectionSetting::currentFresh();

        foreach ($eligibleIds as $voterId) {
            SendVoterTokenJob::dispatch($voterId, $election->id);
        }

        $count = count($eligibleIds);
        AuditLog::record('voter.send_all_tokens', "Menjadwalkan pengiriman email token ke seluruh {$count} pemilih ber-email.");

        return back()->with(
            'status',
            "Pengiriman {$count} email token telah dimasukkan ke antrean dan sedang diproses secara bertahap."
        );
    }

    public function importForm(): View
    {
        return view('admin.voters.import');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:4096'],
        ], [], [
            'file' => 'berkas CSV',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'rb');

        if ($handle === false) {
            return back()->withErrors(['file' => 'Berkas tidak dapat dibaca.']);
        }

        $headerLine = fgets($handle);
        if ($headerLine === false) {
            fclose($handle);

            return back()->withErrors([
                'file' => 'Header CSV wajib berisi kolom name dan email.',
            ]);
        }

        $headerLine = preg_replace('/^\xEF\xBB\xBF/', '', $headerLine) ?? $headerLine;
        $delimiter = (! str_contains($headerLine, ',') && str_contains($headerLine, ';')) ? ';' : ',';
        $header = array_map(
            fn ($cell) => strtolower(trim((string) $cell)),
            str_getcsv($headerLine, $delimiter, '"', '\\')
        );

        $nameIndex = $this->findColumnIndex($header, ['name', 'nama']);
        [$emailIndex, $emailColumn] = $this->resolveEmailColumn($header);

        if ($nameIndex === false || $emailIndex === false) {
            fclose($handle);

            return back()->withErrors([
                'file' => 'Header CSV wajib berisi kolom name dan email.',
            ]);
        }

        $created = 0;
        $skipped = 0;

        // Baca semua baris dulu agar tidak melakukan query EXISTS per baris di dalam transaksi.
        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter, '"', '\\')) !== false) {
            if ($row === [null] || count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }
            $rows[] = $row;
        }
        fclose($handle);

        DB::transaction(function () use ($rows, $nameIndex, $emailIndex, $emailColumn, &$created, &$skipped) {
            $seen = [];
            $pendingRows = [];

            foreach ($rows as $row) {
                $name = trim((string) ($row[$nameIndex] ?? ''));
                $email = strtolower(trim((string) ($row[$emailIndex] ?? '')));

                if ($name === '' || $email === '' || ($emailColumn === 'email' && filter_var($email, FILTER_VALIDATE_EMAIL) === false)) {
                    $skipped++;
                    continue;
                }

                if (isset($seen[$email])) {
                    $skipped++;
                    continue;
                }

                $seen[$email] = true;
                $pendingRows[] = ['name' => $name, 'identifier' => $email];
            }

            // Satu query per chunk (500) untuk cek semua email yang sudah ada di DB.
            $existingEmails = [];
            foreach (array_chunk(array_column($pendingRows, 'identifier'), 500) as $chunk) {
                $found = User::query()
                    ->whereIn('identifier', $chunk)
                    ->pluck('identifier');

                foreach ($found as $existing) {
                    $existingEmails[strtolower((string) $existing)] = true;
                }
            }

            foreach ($pendingRows as $pending) {
                if (isset($existingEmails[$pending['identifier']])) {
                    $skipped++;
                    continue;
                }

                User::create([
                    'name' => $pending['name'],
                    'identifier' => $pending['identifier'],
                    'role' => User::ROLE_USER,
                    'token' => User::generateToken(),
                ]);

                $created++;
            }
        });

        $this->clearElectionCaches();
        AuditLog::record('voter.import', "Impor CSV: {$created} pemilih ditambahkan, {$skipped} baris dilewati.");

        return redirect()->route('admin.voters.index')
            ->with('status', "Impor selesai: {$created} pemilih ditambahkan, {$skipped} baris dilewati.");
    }

    public function export(): StreamedResponse
    {
        $election = ElectionSetting::current();
        $rows = $this->voterExportRows($election);

        AuditLog::record('voter.export', 'Mengekspor '.count($rows).' pemilih beserta token (CSV).');

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['name', 'email', 'token', 'status', 'waktu_memilih']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row['name'],
                    $row['email'],
                    $row['token'],
                    $row['status'],
                    $row['voted_at'],
                ]);
            }

            fclose($out);
        }, 'daftar-pemilih-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportXlsx(VoterXlsxExporter $exporter): BinaryFileResponse
    {
        $election = ElectionSetting::current();
        $rows = $this->voterExportRows($election);
        $path = $exporter->createFile($rows);

        AuditLog::record('voter.export_xlsx', 'Mengekspor '.count($rows).' pemilih beserta token ke Excel (.xlsx).');

        return response()->download($path, 'daftar-pemilih-'.now()->format('Ymd-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function resetStatus(Request $request, User $voter): RedirectResponse
    {
        abort_unless($request->user()?->isSuperadmin(), 403, 'Hanya Superadmin yang dapat mengatur ulang status pemilih.');
        abort_unless($voter->role === User::ROLE_USER, 404);

        $election = ElectionSetting::currentFresh();
        $voteRemoved = false;

        DB::transaction(function () use ($voter, &$election, &$voteRemoved) {
            $election = ElectionSetting::currentFresh();

            $pivot = DB::table('election_user')
                ->where('election_id', $election->id)
                ->where('user_id', $voter->id)
                ->lockForUpdate()
                ->first();

            if ($pivot !== null && filled($pivot->vote_receipt ?? null)) {
                try {
                    $voteId = (int) Crypt::decryptString((string) $pivot->vote_receipt);
                    if ($voteId > 0) {
                        $deleted = Vote::query()
                            ->whereKey($voteId)
                            ->where('election_id', $election->id)
                            ->delete();
                        $voteRemoved = $deleted > 0;
                    }
                } catch (DecryptException $e) {
                    Log::warning('Gagal mendekripsi referensi suara saat reset pemilih.', [
                        'voter_id' => $voter->id,
                        'election_id' => $election->id,
                    ]);
                }
            }

            DB::table('election_user')
                ->where('election_id', $election->id)
                ->where('user_id', $voter->id)
                ->delete();

            $updates = [];
            if ($election->ended_early_at !== null) {
                $updates['ended_early_at'] = null;
            }
            if ($voteRemoved && $election->results_confirmed_at !== null) {
                $updates += [
                    'results_confirmed_at' => null,
                    'results_confirmed_by' => null,
                    'results_calculation_mode' => null,
                    'results_denominator' => null,
                    'results_note' => null,
                    'official_percentages' => null,
                ];
            }

            if ($updates !== []) {
                $election->forceFill($updates)->save();
            }
        });

        $this->clearElectionCaches($election->id);
        AuditLog::record(
            'voter.reset',
            $voteRemoved
                ? "Mereset status token pemilih {$this->auditLabel($voter)} dan menghapus 1 suara sebelumnya secara anonim pada pemilihan {$election->election_title}."
                : "Mereset status pemilih {$this->auditLabel($voter)}."
        );

        return back()->with(
            'status',
            $voteRemoved
                ? "Status & token pemilih {$voter->name} berhasil direset dan suara sebelumnya pada pemilihan ini ikut dihapus."
                : "Status pemilih {$voter->name} berhasil direset."
        );
    }

    /**
     * @return list<array{name: string, email: string, token: string, has_voted: bool, status: string, voted_at: string}>
     */
    private function voterExportRows(ElectionSetting $election): array
    {
        $votedMap = DB::table('election_user')
            ->where('election_id', $election->id)
            ->pluck('voted_at', 'user_id');

        $appTimezone = (string) config('app.timezone', DualTime::TZ_TURKEY);

        return User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('name')
            ->get(['id', 'name', 'identifier', 'token'])
            ->map(function (User $voter) use ($votedMap, $appTimezone) {
                $votedAtRaw = $votedMap->get($voter->id);
                $hasVoted = $votedAtRaw !== null;

                return [
                    'name' => $voter->name,
                    'email' => (string) ($voter->identifier ?? ''),
                    'token' => (string) $voter->token,
                    'has_voted' => $hasVoted,
                    'status' => $hasVoted ? 'Sudah Memilih' : 'Belum Memilih',
                    'voted_at' => $hasVoted
                        ? DualTime::format(Carbon::parse((string) $votedAtRaw, $appTimezone), 'd M Y H:i')
                        : '',
                ];
            })
            ->all();
    }

    private function clearElectionCaches(?int $electionId = null): void
    {
        $id = $electionId ?? ElectionSetting::current()->id;
        ElectionSetting::clearCache($id);
        ElectionResult::clearCache($id);
    }

    /**
     * @return list<int>
     */
    private function validatedSelectedIds(Request $request): array
    {
        $data = $request->validate([
            'voter_ids' => ['required', 'array', 'min:1'],
            'voter_ids.*' => ['integer'],
        ], [
            'voter_ids.required' => 'Pilih minimal satu pemilih terlebih dahulu.',
            'voter_ids.min' => 'Pilih minimal satu pemilih terlebih dahulu.',
        ]);

        return array_values(array_unique(array_map('intval', $data['voter_ids'])));
    }

    private function deleteMatchingVoters(Builder $baseQuery, string $auditAction, string $scopeLabel): RedirectResponse
    {
        $totalTarget = 0;

        $deleted = DB::transaction(function () use ($baseQuery, &$totalTarget) {
            $targetIds = (clone $baseQuery)->lockForUpdate()->pluck('id')->all();
            $totalTarget = count($targetIds);

            if ($totalTarget === 0) {
                return 0;
            }

            $votedIds = [];
            foreach (array_chunk($targetIds, 500) as $chunk) {
                $chunkVoted = DB::table('election_user')
                    ->whereIn('user_id', $chunk)
                    ->distinct()
                    ->pluck('user_id')
                    ->all();
                array_push($votedIds, ...$chunkVoted);
            }

            $deletableIds = array_values(array_diff($targetIds, array_unique($votedIds)));
            $removed = 0;

            foreach (array_chunk($deletableIds, 500) as $chunk) {
                $removed += User::query()
                    ->where('role', User::ROLE_USER)
                    ->whereIn('id', $chunk)
                    ->delete();
            }

            return $removed;
        });

        if ($totalTarget === 0) {
            return back()->withErrors([
                'voter' => "Belum ada data {$scopeLabel} untuk dihapus.",
            ]);
        }

        $skippedVoted = $totalTarget - $deleted;

        if ($deleted === 0) {
            return back()->withErrors([
                'voter' => 'Semua pemilih yang dipilih sudah menggunakan hak pilih dan tidak dapat dihapus. Gunakan menu Pengaturan Pemilihan jika ingin mereset data pemilihan.',
            ]);
        }

        $this->clearElectionCaches();
        AuditLog::record(
            $auditAction,
            "Menghapus {$deleted} {$scopeLabel}" . ($skippedVoted > 0 ? " ({$skippedVoted} pemilih yang sudah memilih dilewati)." : '.')
        );

        $message = "{$deleted} data pemilih berhasil dihapus.";
        if ($skippedVoted > 0) {
            $message .= " {$skippedVoted} pemilih yang sudah memilih dilewati.";
        }

        return back()->with('status', $message);
    }

    private function validated(Request $request, ?User $voter = null): array
    {
        $rawEmail = $request->input('identifier');
        $normalizedEmail = filled($rawEmail) ? strtolower(trim((string) $rawEmail)) : null;
        $request->merge(['identifier' => $normalizedEmail]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'identifier' => [
                'nullable',
                'email',
                'max:190',
                Rule::unique('users', 'identifier')->ignore($voter?->id),
            ],
        ], [], [
            'name' => 'nama',
            'identifier' => 'email',
        ]);

        $data['name'] = trim($data['name']);

        return $data;
    }

    private function hasValidEmail(User $voter): bool
    {
        return filled($voter->identifier)
            && filter_var((string) $voter->identifier, FILTER_VALIDATE_EMAIL) !== false;
    }

    private function formatBatchStatus(int $sent, int $failed, int $skipped, bool $queued): string
    {
        $parts = $queued
            ? ["{$sent} email token dimasukkan ke antrean pengiriman"]
            : ["{$sent} email token berhasil dikirim"];

        if ($failed > 0) {
            $parts[] = "{$failed} gagal";
        }

        if ($skipped > 0) {
            $parts[] = "{$skipped} tanpa email valid dilewati";
        }

        return implode(', ', $parts).'.';
    }

    private function auditLabel(User $voter): string
    {
        return $voter->identifier ? "{$voter->name} ({$voter->identifier})" : $voter->name;
    }

    private function findColumnIndex(array $header, array $candidates): int|false
    {
        foreach ($candidates as $candidate) {
            $index = array_search($candidate, $header, true);
            if ($index !== false) {
                return $index;
            }
        }

        return false;
    }

    /**
     * Mendukung header `email` maupun `identifier` lama agar impor tetap kompatibel.
     *
     * @return array{0: int|false, 1: 'email'|'identifier'|null}
     */
    private function resolveEmailColumn(array $header): array
    {
        $emailIndex = $this->findColumnIndex($header, ['email', 'surel']);
        if ($emailIndex !== false) {
            return [$emailIndex, 'email'];
        }

        $identifierIndex = $this->findColumnIndex($header, ['identifier']);

        return $identifierIndex !== false ? [$identifierIndex, 'identifier'] : [false, null];
    }
}
