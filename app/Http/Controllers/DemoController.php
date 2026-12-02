<?php

namespace App\Http\Controllers;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoController extends Controller
{
    private const ROLE_EMAIL_MAP = [
        'admin' => 'admin@sewain.demo',
        'owner' => 'owner@sewain.demo',
        'user' => 'user@sewain.demo',
    ];

    public function enter(Request $request)
    {
        $roleKey = (string) ($request->input('role') ?: $request->query('role', 'user'));
        $email = self::ROLE_EMAIL_MAP[$roleKey] ?? self::ROLE_EMAIL_MAP['user'];

        DemoSeeder::ensureSeededWithAutoReset();

        $demoUser = User::where('is_demo', true)->where('email', $email)->first()
            ?? User::where('is_demo', true)->firstOrFail();

        Auth::login($demoUser);
        $request->session()->regenerate();
        $request->session()->put('demo_mode', true);
        $request->session()->put('demo_locked', true);
        $request->session()->put('demo_role_key', array_search($demoUser->email, self::ROLE_EMAIL_MAP, true) ?: 'user');

        return $this->redirectForRole($demoUser->role);
    }

    public function switchRole(Request $request)
    {
        $roleKey = (string) $request->input('role', 'user');
        $email = self::ROLE_EMAIL_MAP[$roleKey] ?? self::ROLE_EMAIL_MAP['user'];

        DemoSeeder::ensureSeededWithAutoReset();

        $demoUser = User::where('is_demo', true)->where('email', $email)->firstOrFail();

        Auth::login($demoUser);
        $request->session()->regenerate();
        $request->session()->put('demo_mode', true);
        $request->session()->put('demo_locked', true);
        $request->session()->put('demo_role_key', $roleKey);

        return $this->redirectForRole($demoUser->role);
    }

    public function reset(Request $request)
    {
        if (! $request->session()->get('demo_mode', false) && ! (Auth::check() && Auth::user()->is_demo)) {
            abort(403);
        }

        $currentRole = $request->session()->get('demo_role_key', Auth::user()?->role ?? 'user');
        DemoSeeder::resetDemoData();

        $email = self::ROLE_EMAIL_MAP[$currentRole] ?? self::ROLE_EMAIL_MAP['user'];
        $demoUser = User::where('is_demo', true)->where('email', $email)->first();

        if ($demoUser) {
            Auth::login($demoUser);
            $request->session()->regenerate();
            $request->session()->put('demo_mode', true);
            $request->session()->put('demo_locked', true);
            $request->session()->put('demo_role_key', $currentRole);
        }

        return $this->redirectForRole($demoUser?->role ?? 'user')
            ->with('success', 'Data demo berhasil di-reset ke kondisi awal.');
    }

    public function exit(Request $request)
    {
        $wasLocked = (bool) $request->session()->get('demo_locked', false) || (Auth::check() && Auth::user()->is_demo);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($wasLocked) {
            $request->session()->put('demo_locked', true);
        }

        return redirect()->route('home');
    }

    private function redirectForRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => redirect()->route('home'),
        };
    }
}
