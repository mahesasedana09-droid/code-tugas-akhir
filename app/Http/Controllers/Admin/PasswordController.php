<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('admin.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::min(8)->letters()->numbers()],
            'password_confirmation' => ['required', 'same:password'],
        ], [
            'current_password.current_password' => 'Kata sandi lama tidak sesuai.',
            'password_confirmation.same' => 'Konfirmasi kata sandi tidak sama.',
        ], [
            'password_confirmation' => 'konfirmasi kata sandi',
            'current_password' => 'kata sandi lama',
            'password' => 'kata sandi baru',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Kata sandi berhasil diubah');
    }
}
