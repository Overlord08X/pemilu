<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ElectionSetting;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VoterLoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRouteName());
        }

        return view('auth.voter-login', [
            'settings' => ElectionSetting::current(),
            'site' => SiteSetting::current(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'size:8', 'alpha_num'],
        ], [], [
            'token' => 'token',
        ]);

        $voter = User::query()
            ->where('role', User::ROLE_USER)
            ->where('token', strtoupper(trim($data['token'])))
            ->first();

        if (! $voter) {
            throw ValidationException::withMessages([
                'token' => 'Token tidak valid. Periksa kembali token yang diberikan panitia.',
            ]);
        }

        Auth::login($voter);
        $request->session()->regenerate();

        return redirect()->intended(route('vote.index'));
    }
}
