<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD')</title>
    <style>
        :root{--primary:#2563eb;--primary2:#7c3aed;--dark:#0f172a;--muted:#64748b;--bg:#eef2ff;--card:#fff;--success:#16a34a;--danger:#dc2626;--warning:#f59e0b}
        *{box-sizing:border-box} body{margin:0;font-family:Inter,Arial,sans-serif;background:linear-gradient(135deg,#eef2ff,#f8fafc);color:#0f172a}
        a{text-decoration:none;color:inherit}.app{display:flex;min-height:100vh}.sidebar{width:270px;background:linear-gradient(180deg,#0f172a,#1e1b4b);color:white;padding:24px 18px;position:fixed;top:0;bottom:0;left:0;overflow:auto}.brand{display:flex;align-items:center;gap:12px;margin-bottom:28px}.logo{width:48px;height:48px;border-radius:16px;background:linear-gradient(135deg,#38bdf8,#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:900;font-size:22px;box-shadow:0 12px 30px rgba(56,189,248,.35)}.brand h1{font-size:20px;margin:0}.brand p{margin:2px 0 0;color:#cbd5e1;font-size:12px}.menu-title{font-size:11px;text-transform:uppercase;color:#94a3b8;margin:20px 10px 8px}.nav-link{display:flex;gap:10px;align-items:center;padding:12px 14px;border-radius:14px;margin:6px 0;color:#e2e8f0}.nav-link:hover,.nav-link.active{background:rgba(255,255,255,.12);color:#fff}.content{margin-left:270px;width:calc(100% - 270px);padding:26px}.topbar{background:rgba(255,255,255,.78);backdrop-filter:blur(14px);border:1px solid rgba(226,232,240,.8);border-radius:22px;padding:18px 22px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 15px 40px rgba(15,23,42,.08);margin-bottom:22px}.topbar h2{margin:0;font-size:24px}.user-badge{display:flex;align-items:center;gap:12px}.avatar{width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:white;display:flex;align-items:center;justify-content:center;font-weight:800}.btn{border:0;border-radius:12px;padding:10px 14px;font-weight:700;cursor:pointer;display:inline-flex;gap:7px;align-items:center}.btn-primary{background:linear-gradient(135deg,var(--primary),var(--primary2));color:#fff}.btn-secondary{background:#e2e8f0;color:#0f172a}.btn-danger{background:#fee2e2;color:#991b1b}.btn-success{background:#dcfce7;color:#166534}.btn-warning{background:#fef3c7;color:#92400e}.card{background:rgba(255,255,255,.86);border:1px solid rgba(226,232,240,.9);border-radius:22px;padding:22px;box-shadow:0 15px 35px rgba(15,23,42,.07);margin-bottom:20px}.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}.stat{padding:20px;border-radius:20px;background:linear-gradient(135deg,#fff,#eef2ff);border:1px solid #e2e8f0}.stat span{color:var(--muted);font-size:13px}.stat h3{font-size:30px;margin:8px 0 0}.table-wrap{overflow:auto}table{width:100%;border-collapse:separate;border-spacing:0 10px}th{text-align:left;color:#64748b;font-size:13px;padding:0 12px}td{background:#fff;padding:14px 12px;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0}td:first-child{border-left:1px solid #e2e8f0;border-radius:14px 0 0 14px}td:last-child{border-right:1px solid #e2e8f0;border-radius:0 14px 14px 0}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.form-group{margin-bottom:16px}label{display:block;font-weight:800;margin-bottom:7px}input,select{width:100%;border:1px solid #cbd5e1;border-radius:14px;padding:12px 14px;font-size:14px;background:#fff}input:focus,select:focus{outline:3px solid rgba(37,99,235,.15);border-color:#2563eb}.alert{border-radius:14px;padding:13px 15px;margin-bottom:18px;font-weight:700}.alert-success{background:#dcfce7;color:#166534}.alert-error{background:#fee2e2;color:#991b1b}.searchbar{display:flex;gap:10px;margin-bottom:16px}.searchbar input{max-width:360px}.actions{display:flex;gap:8px;flex-wrap:wrap}.badge{display:inline-flex;padding:6px 10px;border-radius:999px;background:#eef2ff;color:#3730a3;font-weight:800;font-size:12px}.muted{color:#64748b}.pagination{margin-top:15px}.hero{background:linear-gradient(135deg,#2563eb,#7c3aed);color:white;border-radius:24px;padding:26px;display:flex;justify-content:space-between;gap:20px;align-items:center;margin-bottom:20px}.hero h2{margin:0;font-size:30px}.hero p{color:#dbeafe}.empty{text-align:center;padding:28px;color:#64748b}.logout-form{margin:0}@media(max-width:900px){.sidebar{position:relative;width:100%;min-height:auto}.app{display:block}.content{margin-left:0;width:100%;padding:16px}.grid,.form-grid{grid-template-columns:1fr}.topbar{display:block}.searchbar{display:block}.searchbar input{max-width:none;margin-bottom:10px}}
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="logo">S</div>
            <div>
                <h1>SIAKAD</h1>
                <p>Sistem Informasi Akademik</p>
            </div>
        </div>

        <div class="menu-title">Menu Utama</div>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">🏠 Dashboard</a>

        @if(auth()->user()->role === 'admin')
            <div class="menu-title">Admin</div>
            <a class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">👨‍🏫 Data Dosen</a>
            <a class="nav-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">🎓 Data Mahasiswa</a>
            <a class="nav-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}" href="{{ route('mata-kuliah.index') }}">📚 Mata Kuliah</a>
            <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">🗓️ Jadwal</a>
            <a class="nav-link {{ request()->routeIs('admin.krs') ? 'active' : '' }}" href="{{ route('admin.krs') }}">📝 Data KRS</a>
        @else
            <div class="menu-title">Mahasiswa</div>
            <a class="nav-link {{ request()->routeIs('mahasiswa.jadwal') ? 'active' : '' }}" href="{{ route('mahasiswa.jadwal') }}">🗓️ Jadwal Kuliah</a>
            <a class="nav-link {{ request()->routeIs('krs.*') ? 'active' : '' }}" href="{{ route('krs.index') }}">📝 KRS Saya</a>
        @endif
    </aside>

    <main class="content">
        <div class="topbar">
            <div>
                <h2>@yield('title', 'Dashboard')</h2>
                <div class="muted">Selamat datang di Sistem Informasi Akademik Sederhana</div>
            </div>
            <div class="user-badge">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                <div>
                    <b>{{ auth()->user()->name }}</b><br>
                    <span class="badge">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                <form class="logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

        @yield('content')
    </main>
</div>
</body>
</html>
