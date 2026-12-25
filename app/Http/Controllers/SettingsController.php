<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function account()
    {
        $user = Auth::user();

        return view('pages.settings.account', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->regenerate();

        return redirect()->route('settings.account')->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    public function privacy()
    {
        $user = Auth::user();

        return view('pages.settings.privacy', compact('user'));
    }

    public function updatePrivacy(Request $request)
    {
        $user = Auth::user();

        $publicEnabled = $request->boolean('public_portfolio_enabled');
        $slug = $user->public_portfolio_slug;

        if ($publicEnabled && empty($slug)) {
            $base = Str::slug($user->name) ?: 'mahasiswa';
            $slug = $base.'-'.strtolower(Str::random(6));
        }

        $user->update([
            'reviewer_visibility' => $request->boolean('reviewer_visibility'),
            'ai_consent' => $request->boolean('ai_consent'),
            'public_portfolio_enabled' => $publicEnabled,
            'public_portfolio_slug' => $slug,
        ]);

        return redirect()->route('settings.privacy')->with('success', 'Preferensi privasi dan persetujuan AI berhasil disimpan.');
    }
}
