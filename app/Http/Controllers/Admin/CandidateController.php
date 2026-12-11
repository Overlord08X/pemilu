<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\ElectionSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CandidateController extends Controller
{
    public function index(Request $request): View
    {
        $election = $this->resolveElection($request);

        return view('admin.candidates.index', [
            'election' => $election,
            'candidates' => Candidate::query()
                ->where('election_id', $election->id)
                ->orderBy('candidate_number')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.candidates.form', [
            'candidate' => new Candidate,
            'election' => $this->resolveElection($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $election = $this->resolveElection($request);

        $candidate = Candidate::create($this->validated($request, $election) + [
            'election_id' => $election->id,
        ]);

        AuditLog::record('candidate.create', "Menambahkan kandidat {$candidate->label()} - {$candidate->name}.");

        return redirect()->route('admin.candidates.index', ['election_id' => $election->id])
            ->with('status', 'Kandidat berhasil ditambahkan.');
    }

    public function edit(Request $request, Candidate $candidate): View
    {
        return view('admin.candidates.form', [
            'candidate' => $candidate,
            'election' => $candidate->election,
        ]);
    }

    public function update(Request $request, Candidate $candidate): RedirectResponse
    {
        $candidate->update($this->validated($request, $candidate->election, $candidate));

        AuditLog::record('candidate.update', "Memperbarui kandidat {$candidate->label()} - {$candidate->name}.");

        return redirect()->route('admin.candidates.index', ['election_id' => $candidate->election_id])
            ->with('status', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy(Request $request, Candidate $candidate): RedirectResponse
    {
        if ($candidate->votes()->exists()) {
            return back()->withErrors([
                'candidate' => 'Kandidat sudah memiliki suara dan tidak dapat dihapus.',
            ]);
        }

        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $label = "{$candidate->label()} - {$candidate->name}";
        $electionId = $candidate->election_id;
        $candidate->delete();

        AuditLog::record('candidate.delete', "Menghapus kandidat {$label}.");

        return redirect()->route('admin.candidates.index', ['election_id' => $electionId])
            ->with('status', 'Kandidat berhasil dihapus.');
    }

    /**
     * Pemilihan yang sedang dikelola: default yang aktif, bisa dipilih lewat ?election_id=
     * agar admin dapat menyiapkan kandidat sebelum pemilihan diaktifkan.
     */
    private function resolveElection(Request $request): ElectionSetting
    {
        $id = (int) $request->query('election_id');

        if ($id > 0) {
            return ElectionSetting::query()->find($id) ?? ElectionSetting::current();
        }

        return ElectionSetting::current();
    }

    private function validated(Request $request, ElectionSetting $election, ?Candidate $candidate = null): array
    {
        $data = $request->validate([
            'candidate_number' => [
                'required', 'integer', 'min:1', 'max:999',
                Rule::unique('candidates', 'candidate_number')
                    ->where(fn ($query) => $query->where('election_id', $election->id))
                    ->ignore($candidate?->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'vice_name' => ['nullable', 'string', 'max:120'],
            'vision' => ['required', 'string', 'max:5000'],
            'mission' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'candidate_number' => 'nomor urut',
            'name' => 'nama ketua',
            'vice_name' => 'nama wakil',
            'vision' => 'visi',
            'mission' => 'misi',
            'photo' => 'foto',
        ]);

        if ($request->hasFile('photo')) {
            if ($candidate?->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }

            $data['photo'] = $request->file('photo')->store('candidates', 'public');
        }

        return $data;
    }
}
