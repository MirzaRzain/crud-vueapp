<?php

namespace App\Http\Controllers\Auth;

use Carbon\Carbon;

use App\Models\User;
use App\Models\OtpToken;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\SendOTP;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register (Request $request )
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json(['message' => 'Registrasi berhasil'], 201);
    }

    public function login (Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($request->only('email', 'password'))){
            $user = Auth::user();
            $otp = Str::random(6);
            OtpToken::create([
                'user_id' => $user->id,
                'token' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
            ]);
            Mail::to($user->email)->send(new SendOTP($otp));

            return response()->json(['message' => 'OTP telah dikirim ke email Anda'], 200);
        }

        return response()->json(['message' => 'Email atau password salah'], 401);
    }

   public function verifyOTP(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp' => 'required',
        ]);

        // Cari user berdasarkan email
        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }

        // Cari OTP berdasarkan user_id dan token
        $otp = OtpToken::where('user_id', $user->id)
            ->where('token', $validated['otp'])
            ->where('expires_at', '>', Carbon::now()) // Pastikan OTP belum kedaluwarsa
            ->first();

        if ($otp) {
            // Hapus OTP setelah berhasil diverifikasi
            $otp->delete();

            // Buat token untuk autentikasi menggunakan Sanctum
            $token = $user->createToken('YourAppName')->plainTextToken;

            return response()->json([
                'success' => true,
                'token' => $token,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid OTP or OTP has expired'], 400);
    }


}
