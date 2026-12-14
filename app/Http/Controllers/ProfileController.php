<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $totalPesanan = $user->laundryOrders()->count();

        return view('profile.show', compact('user', 'totalPesanan'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_telepon' => 'nullable|string|max:20',
        ]);

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|min:8|confirmed|different:current_password',
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
        ]);

        // Cast 'hashed' pada model User otomatis meng-hash password.
        $request->user()->update(['password' => $request->password]);

        return redirect()->route('profile.show')->with('success', 'Password berhasil diganti.');
    }
}
