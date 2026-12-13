<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VoterController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = (string) $request->query('status');
        $election = ElectionSetting::current();

        $voters = User::query()
            ->where('role', User::ROLE_USER)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('identifier', 'like', "%{$search}%");
                });
            })
            ->when($status === 'sudah', fn ($query) => $query->whereHas(
                'elections',
                fn ($relation) => $relation->whereKey($election->id)
            ))
            ->when($status === 'belum', fn ($query) => $query->whereDoesntHave(
                'elections',
                fn ($relation) => $relation->whereKey($election->id)
            ))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        // Status "sudah memilih" hanya bermakna untuk pemilihan yang sedang ditampilkan.
        $votedIds = $voters->pluck('id')->isEmpty()
            ? []
            : DB::table('election_user')
                ->where('election_id', $election->id)
                ->whereIn('user_id', $voters->pluck('id'))
                ->pluck('user_id')
                ->all();

        return view('admin.voters.index', compact('voters', 'search', 'status', 'election', 'votedIds'));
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

        AuditLog::record('voter.delete', "Menghapus pemilih {$label}.");

        return back()->with('status', "Pemilih {$name} berhasil dihapus.");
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

        AuditLog::record('voter.import', "Impor CSV: {$created} pemilih ditambahkan, {$skipped} baris dilewati.");

        return redirect()->route('admin.voters.index')
            ->with('status', "Impor selesai: {$created} pemilih ditambahkan, {$skipped} baris dilewati.");
    }

    public function export(): StreamedResponse
    {
        $election = ElectionSetting::current();
        $votedIds = DB::table('election_user')->where('election_id', $election->id)->pluck('user_id')->all();

        $voters = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('name')
            ->get();

        AuditLog::record('voter.export', "Mengekspor {$voters->count()} pemilih beserta token.");

        return response()->streamDownload(function () use ($voters, $votedIds) {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['name', 'email', 'token', 'status']);

            foreach ($voters as $voter) {
                fputcsv($out, [
                    $voter->name,
                    $voter->identifier,
                    $voter->token,
                    in_array($voter->id, $votedIds, true) ? 'Sudah Memilih' : 'Belum Memilih',
                ]);
            }

            fclose($out);
        }, 'daftar-pemilih-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function resetStatus(User $voter): RedirectResponse
    {
        abort_unless($voter->role === User::ROLE_USER, 404);

        $election = ElectionSetting::current();
        $voter->elections()->detach($election->id);

        AuditLog::record('voter.reset', "Mereset status pemilih {$this->auditLabel($voter)}.");

        return back()->with('status', "Status pemilih {$voter->name} berhasil direset.");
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
