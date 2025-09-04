<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all(); // Ambil semua data user
        return view('users.index', [
            'users' => $users,
            'title' => 'Admin',
            'menu' => 'Users'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create', [
            'title' => 'Admin',
            'menu' => 'Users',
        ]); // Tampilkan form untuk membuat user baru
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed',
            'avatar' => 'nullable|image|max:5120|mimes:jpeg,png,jpg,gif',
            'level' => 'required|string|in:admin,user',
        ]);

        $avatarPath = $request->file('avatar') ? $request->file('avatar')->store('user', 'public') : null;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'avatar' => $avatarPath,
            'level' => $request->level,
        ]);

        return redirect()->route('users.index')->with('pesan', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $users = User::findOrFail($id); // Cari user berdasarkan ID
        return view('users.edit', compact('users'), [
            'title' => 'Admin',
            'menu' => 'User',
        ]); // Tampilkan form untuk mengedit user
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'password' => 'nullable|string|confirmed',
            'avatar' => 'nullable|image|max:5120|mimes:jpeg,png,jpg,gif',
        ]);

        $users = User::findOrFail($id);

        // Jika ada file avatar baru, hapus avatar lama dan simpan avatar baru
        if ($request->hasFile('avatar')) {
            if ($users->avatar && file_exists(storage_path('app/public/'.$users->avatar))) {
                unlink(storage_path('app/public/'.$users->avatar));
            }
            $users->avatar = $request->file('avatar')->store('user', 'public');
        }

        $users->name = $request->name;
        $users->email = $request->email;

        if ($request->password) {
            $users->password = Hash::make($request->password);
        }

        $users->save();

        return redirect()->route('users.index')->with('pesan', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();

        return redirect()->route('users.index')->with('pesan', 'User berhasil dihapus.');
    }
}
