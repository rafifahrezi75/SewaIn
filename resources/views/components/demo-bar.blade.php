@if (session('demo_mode') || (auth()->check() && auth()->user()->is_demo))
    <div style="position:fixed;bottom:16px;right:16px;z-index:9999;background:#0f172a;color:#f8fafc;padding:10px 14px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.25);display:flex;align-items:center;gap:8px;font-size:12px;font-family:sans-serif;border:1px solid rgba(255,255,255,0.12);">
        <span style="background:#2563eb;color:#fff;padding:2px 8px;border-radius:999px;font-weight:700;letter-spacing:0.03em;">DEMO</span>
        <form action="{{ route('demo.switch-role') }}" method="POST" style="display:flex;align-items:center;gap:6px;margin:0;">
            @csrf
            <select name="role" onchange="this.form.submit()" style="background:#1e293b;color:#f8fafc;border:1px solid #334155;border-radius:8px;padding:4px 8px;font-size:12px;cursor:pointer;">
                <option value="user" {{ (session('demo_role_key', auth()->user()?->role) === 'user') ? 'selected' : '' }}>Customer</option>
                <option value="admin" {{ (session('demo_role_key', auth()->user()?->role) === 'admin') ? 'selected' : '' }}>Admin</option>
                <option value="owner" {{ (session('demo_role_key', auth()->user()?->role) === 'owner') ? 'selected' : '' }}>Owner</option>
            </select>
        </form>
        <form action="{{ route('demo.reset') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="background:#334155;color:#f8fafc;border:none;border-radius:8px;padding:5px 10px;font-size:12px;cursor:pointer;font-weight:600;">Reset</button>
        </form>
    </div>
@endif
