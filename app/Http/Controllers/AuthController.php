<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        if ($request->wantsJson()) {
            $rules = [
                'username' => 'nullable|string|max:25',
                'email' => 'required|string|unique:table_user,email',
                'password' => 'required|string|min:6',
                'provider' => 'required|string|in:password,google',
                'role' => 'required|string|in:admin,employee',
                'jatah_cuti' => 'required|integer',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal',
                    'errMessage' => $validator->errors(),
                ], 422);
            }

            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'provider' => $request->provider,
                'role' => $request->role,
                'jatah_cuti' => $request->jatah_cuti,
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Registrasi berhasil',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ], 201);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data yang dikirim bukan JSON',
        ], 415);
    }

    public function login(Request $request)
    {
        if ($request->wantsJson()) {
            $validator = Validator::make($request->all(), [
                'email' => 'required|string',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validasi gagal',
                    'errMessage' => $validator->errors(),
                ], 422);
            }

            $user = User::where('email', $request->email)->first();

            if (! $user || ! Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'email atau password salah',
                ], 401);
            }

            if ($user->provider !== 'password') {
                return response()->json([
                    'status' => false,
                    'message' => 'Email ini terhubung dengan Google. Silakan login menggunakan Google!',
                ], 400);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'Login berhasil',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Data yang dikirim bukan JSON',
        ], 415);
    }

    /**
     * Redirect user ke halaman login Google.
     */
    public function redirectToGoogle()
    {
        $driver = Socialite::driver('google');

        return $driver->stateless()->redirect(); // abaikan error stateless()
    }

    /**
     * Handle callback dari Google.
     */
    public function callbackFromGoogle(): JsonResponse
    {
        if (! request()->has('code')) {
            return response()->json([
                'message' => 'Failed to login via Google',
                'error' => 'Missing authorization code from Google.',
            ], 400);
        }
        try {
            $googleUser = Socialite::driver('google')->stateless()->user(); // abaikan error stateless()

            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'username' => $user->username ?? Str::slug($googleUser->getName(), '_'),
                    'provider' => 'google',
                ]);
            } else {
                $user = User::create([
                    'username' => Str::slug($googleUser->getName(), '_'),
                    'email' => $googleUser->getEmail(),
                    'password' => null,
                    'provider' => 'google',
                    'role' => 'employee',
                    'jatah_cuti' => 12,
                ]);
            }
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login success via Google',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to login via Google',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
