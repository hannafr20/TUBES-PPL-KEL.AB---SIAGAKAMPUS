<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // Halaman "Profil saya"
    public function show(Request $request): View
    {
        $user = $request->user()->load('emergencyContacts');

        return view('profil.show', compact('user'));
    }

    // Form "Edit data diri"
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    // Simpan perubahan data diri
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('profile.show')
            ->with('status', 'Data diri berhasil diperbarui.');
    }
}