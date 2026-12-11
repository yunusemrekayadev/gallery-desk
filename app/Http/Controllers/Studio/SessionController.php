<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create(Request $request, string $locale): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('studio.index', ['locale' => $locale]);
        }

        return view('studio.login');
    }

    public function store(Request $request, string $locale): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:72'],
        ]);
        $credentials['email'] = strtolower($credentials['email']);
        if (strlen($credentials['password']) > 72 || ! Auth::attempt($credentials)) {
            throw ValidationException::withMessages(['email' => __('gallery.invalid_credentials')]);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('studio.index', ['locale' => $locale]));
    }

    public function destroy(Request $request, string $locale): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('gallery.index', ['locale' => $locale]);
    }
}
