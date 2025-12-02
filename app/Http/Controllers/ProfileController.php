<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'phone'            => 'nullable|string|max:20',
            'address'          => 'nullable|string|max:500',
            'profile_picture'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();

        // Ambil input text (tanpa profile_picture)
        $data = $request->only('name', 'phone', 'address');

        // Jika upload foto
        if ($request->hasFile('profile_picture')) {

            // Hapus foto lama kalau ada
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Upload foto baru
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $data['profile_picture'] = $path;
        }

        // Update data user
        $user->update($data);

        return redirect()->route('profile')
            ->with('success', 'Profile updated successfully!');
    }
}
