<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    // TODO: Tambahkan rate limiting pada route login & register di RouteServiceProvider
    // atau gunakan middleware 'throttle:5,1' pada route group auth

    public function login(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Email atau password salah.'],
                ]);
            }

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'foto_profil' => $user->foto_profil,
                ],
                'token' => $token,
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('login error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal login. Silakan coba lagi.'], 500);
        }
    }

    public function register(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users'],
                'phone' => ['required', 'string', 'max:20'],
                'password' => ['required', 'min:6', 'confirmed'],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => 'user',
                'password' => Hash::make($request->password),
            ]);

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'foto_profil' => $user->foto_profil,
                ],
                'token' => $token,
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('register error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal mendaftar. Silakan coba lagi.'], 500);
        }
    }

    public function daftarMitra(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users'],
                'phone' => ['required', 'string', 'max:20'],
                'password' => ['required', 'min:6', 'confirmed'],
                'nama_usaha' => ['nullable', 'string', 'max:255'],
                'alamat' => ['required', 'string'],
                'layanan' => ['required', 'array', 'min:1'],
                'jam_buka' => ['nullable', 'string'],
                'jam_tutup' => ['nullable', 'string'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'foto_usaha' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => 'mitra',
                'password' => Hash::make($request->password),
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto_usaha')) {
                try {
                    $fotoPath = $request->file('foto_usaha')->store('foto-usaha', 'public');
                } catch (\Throwable $e) {
                    Log::warning('Gagal upload foto_usaha saat daftar mitra: ' . $e->getMessage());
                    // Lanjutkan tanpa foto, tidak perlu gagalkan pendaftaran
                }
            }

            Mitra::create([
                'user_id' => $user->id,
                'nama_usaha' => $request->nama_usaha,
                'alamat' => $request->alamat,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'layanan' => $request->layanan,
                'jam_buka' => $request->jam_buka,
                'jam_tutup' => $request->jam_tutup,
                'foto_usaha' => $fotoPath,
                'status' => 'pending',
            ]);

            $token = $user->createToken('mobile-app')->plainTextToken;

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'foto_profil' => $user->foto_profil,
                ],
                'token' => $token,
                'message' => 'Pendaftaran mitra berhasil! Menunggu verifikasi admin.',
            ], 201);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('daftarMitra error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['message' => 'Gagal mendaftar mitra. Silakan coba lagi.'], 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json(['message' => 'Berhasil logout.']);
        } catch (\Throwable $e) {
            Log::error('logout error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal logout.'], 500);
        }
    }

    public function me(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $user->load('mitra');

            return response()->json([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'role' => $user->role,
                'foto_profil' => $user->foto_profil,
                'mitra' => $user->mitra,
            ]);
        } catch (\Throwable $e) {
            Log::error('me error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memuat profil.'], 500);
        }
    }

    public function updateProfil(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => ['sometimes', 'string', 'max:255'],
                'phone' => ['sometimes', 'string', 'max:20'],
                'password' => ['sometimes', 'min:6', 'confirmed'],
            ]);

            $user = $request->user();
            $data = $request->only(['name', 'phone']);

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return response()->json(['message' => 'Profil diperbarui.', 'user' => $user]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('updateProfil error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memperbarui profil.'], 500);
        }
    }

    public function updateFotoProfil(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ]);

            $user = $request->user();

            // Hapus foto lama jika ada
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $path = $request->file('foto_profil')->store('foto-profil', 'public');
            $user->update(['foto_profil' => $path]);

            return response()->json(['message' => 'Foto profil diperbarui.', 'foto_profil' => $path]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('updateFotoProfil error: ' . $e->getMessage());
            return response()->json(['message' => 'Gagal memperbarui foto profil.'], 500);
        }
    }
}
