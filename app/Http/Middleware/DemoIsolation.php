<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoIsolation
{
    public function handle(Request $request, Closure $next)
    {
        $isDemoUser = Auth::check() && (bool) Auth::user()->is_demo;
        $isDemoSession = (bool) $request->session()->get('demo_mode', false);
        $isDemoLocked = (bool) $request->session()->get('demo_locked', false) || $isDemoUser || $isDemoSession;

        if ($isDemoLocked && $request->is('login', 'register')) {
            return redirect()->route('home')->with('warning', 'Akses login dan register dinonaktifkan pada mode demo.');
        }

        if (($isDemoUser || $isDemoSession) && (
            $request->is('profil/update')
            || ($request->is('admin/admin-owner', 'admin/admin-owner/*') && ! $request->isMethod('get'))
        )) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Fitur ini dinonaktifkan pada Mode Demo.'], 403);
            }

            return redirect()->back()->with('warning', 'Fitur ini dinonaktifkan pada Mode Demo.');
        }

        return $next($request);
    }
}
