<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AbuseService;
use App\Services\ReferralService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function register(Request $request, ReferralService $referrals, AbuseService $abuse)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|min:8',
            'referral_code' => 'nullable|string',
        ]);

        $user = User::query()->create([
            'email' => $data['email'],
            'password' => $data['password'] ? Hash::make($data['password']) : null,
            'referral_code' => Str::upper(Str::random(8)),
            'last_ip' => $request->ip(),
        ]);

        $referrals->createReferral($user, $data['referral_code'] ?? null);
        $abuse->checkRegistrationAbuse($request->ip());

        $token = $user->createToken('api')->plainTextToken;

        return response()->json(['token' => $token, 'user' => $user]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::query()->where('email', $data['email'])->first();
        if (!$user || !$user->password || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user]);
    }

    public function requestMagicLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $user = User::query()->where('email', $data['email'])->first();
        if (!$user) {
            return response()->json(['message' => 'If that email exists, a link has been sent.']);
        }

        $token = Str::random(64);
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $url = rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/magic?token=' . $token . '&email=' . urlencode($user->email);

        Mail::raw("Your magic login link: {$url}", function ($message) use ($user) {
            $message->to($user->email)->subject('Alle-AI Magic Login Link');
        });

        return response()->json(['message' => 'If that email exists, a link has been sent.']);
    }

    public function verifyMagicLink(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'token' => 'required',
        ]);

        $record = \DB::table('password_reset_tokens')->where('email', $data['email'])->first();
        if (!$record || !Hash::check($data['token'], $record->token)) {
            return response()->json(['message' => 'Invalid or expired link.'], 401);
        }

        $user = User::query()->where('email', $data['email'])->firstOrFail();
        $token = $user->createToken('api')->plainTextToken;

        return response()->json(['token' => $token, 'user' => $user]);
    }

    public function googleRedirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function googleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::query()->firstOrCreate(
            ['google_id' => $googleUser->getId()],
            [
                'email' => $googleUser->getEmail(),
                'referral_code' => Str::upper(Str::random(8)),
            ]
        );

        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['token' => $token, 'user' => $user]);
    }
}
