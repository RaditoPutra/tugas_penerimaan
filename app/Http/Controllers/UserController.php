<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class UserController extends Controller
{
    public function register(Request $request)
{
    $request->validate([
        'nama'          => 'required|string',
        'email'         => 'required|email|unique:users,email',
        'password'      => 'required|string|min:6',
        'bio'           => 'nullable|string',
        'tanggal_lahir' => 'nullable|date',
        'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $fotoPath = null;
    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('foto', 'public');
    }

    $user = User::create([
        'nama'          => $request->nama,
        'email'         => $request->email,
        'password'      => Hash::make($request->password),
        'bio'           => $request->bio,
        'tanggal_lahir' => $request->tanggal_lahir,
        'foto'          => $fotoPath, 
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'User registered successfully',
        'user' => $user,
        'token_type' => 'Bearer',
        'access_token' => $token,
    ], 201);
}


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            Log::warning('Login gagal untuk email: '.$request->email);

            return response()->json([
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        Log::info('Login berhasil (TOKEN)', ['id' => $user->id, 'email' => $user->email]);

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $user,
            'token_type' => 'Bearer',
            'access_token' => $token,
        ]);
    }

    public function me(Request $request)
{
    return response()->json([
        'user' => $request->user()
    ]);
}


    public function profileView(Request $request)
{
    $user = $request->user();
    \Log::info('Data user yang dikirim ke profileView: ', $user ? $user->toArray() : []);

    return view('profilView', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = $request->user(); 

    $request->validate([
        'nama'          => 'sometimes|required|string',
        'email'         => 'sometimes|required|email|unique:users,email,' . $user->id,
        'password'      => 'nullable|string|min:6|confirmed', 
        'bio'           => 'nullable|string',
        'tanggal_lahir' => 'nullable|date',
        'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->filled('nama')) $user->nama = $request->nama;
    if ($request->filled('email')) $user->email = $request->email;
    if ($request->filled('bio')) $user->bio = $request->bio;
    if ($request->filled('tanggal_lahir')) $user->tanggal_lahir = $request->tanggal_lahir;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    if ($request->hasFile('foto')) {
        $fotoPath = $request->file('foto')->store('foto', 'public');
        $user->foto = $fotoPath;
    }

    $user->save();

    return response()->json([
        'message' => 'Profil berhasil diperbarui',
        'user' => $user,
    ]);
}

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
