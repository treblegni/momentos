<?php

namespace App\Http\Controllers;

use App\Mail\MagicLinkMail;
use App\Models\MagicLink;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function magicLink(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $token = Str::random(64);
        MagicLink::create([
            'email' => strtolower($request->email),
            'token' => $token,
            'expires_at' => now()->addMinutes(15),
        ]);

        $link = config('app.url').'/api/auth/verify?token='.$token;
        Mail::to($request->email)->send(new MagicLinkMail($link));

        return response()->json(['message' => 'Magic link sent.']);
    }

    public function verify(Request $request)
    {
        $magicLink = MagicLink::where('token', $request->query('token'))->first();

        if (! $magicLink || ! $magicLink->isValid()) {
            return redirect(config('app.frontend_url').'/login?error=invalid_link');
        }

        $magicLink->update(['used_at' => now()]);

        $user = User::firstOrCreate(
            ['email' => $magicLink->email],
            ['name' => null]
        );

        $request->session()->regenerate();
        auth()->login($user);

        return redirect(config('app.frontend_url').'/gallery');
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Logged out.']);
    }
}
