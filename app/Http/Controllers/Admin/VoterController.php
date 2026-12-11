<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        return view('admin.voters.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'identifier' => ['nullable', 'string', 'max:100', 'unique:users,identifier'],
        ], [], [
            'name' => 'nama',
            'identifier' => 'NIP/ID Karyawan',
        ]);

        $voter = User::create([
            'name' => $data['name'],
            'identifier' => $data['identifier'] ?? null,
            'role' => User::ROLE_USER,
            'token' => User::generateToken(),
        ]);

        AuditLog::record('voter.create', "Menambahkan pemilih {$voter->name}.");

        return redirect()->route('admin.voters.index')
            ->with('status', "Pemilih ditambahkan. Token: {$voter->token}");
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

        $header = array_map(
            fn ($cell) => strtolower(trim((string) $cell)),
            fgetcsv($handle) ?: []
        );
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0] ?? '');

        $nameIndex = array_search('name', $header, true);
        $identifierIndex = array_search('identifier', $header, true);

        if ($nameIndex === false || $identifierIndex === false) {
            fclose($handle);

            return back()->withErrors([
                'file' => 'Header CSV wajib berisi kolom name dan identifier.',
            ]);
        }

        $created = 0;
        $skipped = 0;

        // Baca semua baris dulu agar tidak melakukan query EXISTS per baris di dalam transaksi.
        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        DB::transaction(function () use ($rows, $nameIndex, $identifierIndex, &$created, &$skipped) {
            $seen        = [];
            $pendingRows = [];

            foreach ($rows as $row) {
                $name       = trim((string) ($row[$nameIndex]       ?? ''));
                $identifier = trim((string) ($row[$identifierIndex] ?? ''));

                if ($name === '' || $identifier === '') {
                    $skipped++;
                    continue;
                }

                $key = strtolower($identifier);

                if (isset($seen[$key])) {
                    $skipped++;
                    continue;
                }

                $seen[$key]    = true;
                $pendingRows[] = ['name' => $name, 'identifier' => $identifier];
            }

            // Satu query per chunk (500) untuk cek semua identifier yang sudah ada di DB.
            $existingIds = [];
            foreach (array_chunk(array_column($pendingRows, 'identifier'), 500) as $chunk) {
                $found = User::query()
                    ->whereIn('identifier', $chunk)
                    ->pluck('identifier');

                foreach ($found as $existingId) {
                    $existingIds[strtolower((string) $existingId)] = true;
                }
            }

            foreach ($pendingRows as $pending) {
                if (isset($existingIds[strtolower($pending['identifier'])])) {
                    $skipped++;
                    continue;
                }

                User::create([
                    'name'       => $pending['name'],
                    'identifier' => $pending['identifier'],
                    'role'       => User::ROLE_USER,
                    'token'      => User::generateToken(),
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
            fputcsv($out, ['name', 'identifier', 'token', 'status']);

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

        AuditLog::record('voter.reset', "Mereset status pemilih {$voter->name} ({$voter->identifier}).");

        return back()->with('status', "Status pemilih {$voter->name} berhasil direset.");
    }
}
