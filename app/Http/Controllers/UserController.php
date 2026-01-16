<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user (Hanya untuk Admin).
     */
    public function index()
    {
        $users = User::all();
        return view('v_user.index', compact('users'));
    }

    /**
     * Menampilkan form untuk menambah user baru.
     */
    public function create()
    {
        return view('v_user.create');
    }

    /**
     * Menyimpan data user baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:administrator,user',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'User baru berhasil didaftarkan.');
    }

    /**
     * Menampilkan profil pribadi user yang sedang login.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('v_user.profile', compact('user'));
    }

    /**
     * Menampilkan form edit profil milik sendiri.
     */
    public function edit_profile()
    {
        $user = Auth::user();
        return view('v_user.edit_profile', compact('user'));
    }

    /**
     * Menampilkan detail user tertentu.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('v_user.show', compact('user'));
    }

    /**
     * Menampilkan form untuk mengedit user lain (Fungsi Admin).
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('v_user.edit', compact('user'));
    }

    /**
     * Memperbarui data user (Termasuk upload Foto/Avatar).
     */
   public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        'password' => 'nullable|string|min:8|confirmed', // Tetap nullable agar opsional
    ]);

    $data = $request->only(['name', 'email', 'role']);

    // --- BAGIAN PERUBAHAN UNTUK CROPPING ---
    if ($request->filled('cropped_avatar')) {
        // 1. Hapus foto lama jika ada
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // 2. Olah data Base64 dari Cropper.js
        $imageData = $request->input('cropped_avatar');
        $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        $imageData = str_replace(' ', '+', $imageData);
        $imageBinary = base64_decode($imageData);

        // 3. Simpan ke storage dengan nama unik
        $fileName = 'avatars/' . uniqid() . '.jpg';
        Storage::disk('public')->put($fileName, $imageBinary);
        
        $data['avatar'] = $fileName;
    }
    // ---------------------------------------

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    if (Auth::id() == $id) {
        return redirect()->route('users.profile')->with('success', 'Profil dan posisi foto berhasil diperbarui.');
    }

    return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui.');
}
    /**
     * Menghapus user dari database beserta filenya.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Hapus file avatar dari storage jika ada sebelum menghapus record user
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}