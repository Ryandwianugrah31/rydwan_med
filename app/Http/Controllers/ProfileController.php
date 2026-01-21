<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(ProfileUpdateRequest $request): RedirectResponse
{
    // ===========================
    // 1. UPDATE DATA USER LOGIN
    // ===========================
    $request->user()->fill($request->validated());

    if ($request->user()->isDirty('email')) {
        $request->user()->email_verified_at = null;
    }

    $request->user()->save();


    // ===========================
    // 2. UPDATE DATA PASIEN
    // ===========================
    // siapkan variabel update supaya tidak ketimpa null
    $data = [
        'nama_pasien'     => $request->user()->name,
        'email'           => $request->user()->email,
        'tinggi_badan'    => $request->tinggi_badan,
        'berat_badan'     => $request->berat_badan,
        'alergi_obat'     => $request->alergi_obat,
        'riwayat_penyakit'=> $request->riwayat_penyakit,
    ];

    // jika tanggal lahir dikirim form, maka update
    if ($request->filled('tanggal_lahir')) {
        $data['tanggal_lahir'] = $request->tanggal_lahir;
    }

    $request->user()->pasien()->updateOrCreate(
        ['user_id' => $request->user()->id],
        $data
    );

    return Redirect::route('profile.edit')->with('status', 'profile-updated');
}


    
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
