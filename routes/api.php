<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Route untuk login (mengembalikan token Sanctum)
| dan route API yang dilindungi token.
|
*/

// ---------------------------
// 🔐 LOGIN API
// ---------------------------
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Email atau password salah'], 401);
    }

    // Hapus token lama agar 1 user hanya punya 1 token aktif (opsional)
    $user->tokens()->delete();

    // Buat token baru
    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'message' => 'Login berhasil',
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);
});

// ---------------------------
// 📦 PROTECTED API
// ---------------------------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/wisata', [MapController::class, 'getWisata']);
});
