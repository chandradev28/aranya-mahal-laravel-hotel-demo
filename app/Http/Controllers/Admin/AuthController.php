<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (auth()->user()?->is_admin) {
            return redirect()->route('admin.bookings.index');
        }

        return view('admin.login');
    }

    public function store(AdminLoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->safe()->only(['email', 'password']), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Those details did not match our records.'])->onlyInput('email');
        }

        if (! $request->user()?->is_admin) {
            Auth::logout();

            return back()->withErrors(['email' => 'This account does not have access to the stay desk.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.bookings.index'));
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    }
}
