<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIAKAD</title>
    <style>
        *{box-sizing:border-box} body{margin:0;min-height:100vh;font-family:Inter,Arial,sans-serif;background:linear-gradient(135deg,#0f172a,#1d4ed8,#7c3aed);display:flex;align-items:center;justify-content:center;padding:20px;color:#0f172a}.wrap{width:960px;display:grid;grid-template-columns:1.1fr .9fr;background:rgba(255,255,255,.95);border-radius:30px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.25)}.left{padding:50px;background:linear-gradient(135deg,rgba(37,99,235,.95),rgba(124,58,237,.95));color:white;position:relative}.logo{width:70px;height:70px;border-radius:24px;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:900;margin-bottom:24px;border:1px solid rgba(255,255,255,.25)}h1{font-size:42px;margin:0 0 12px}.left p{font-size:16px;color:#dbeafe;line-height:1.7}.feature{display:grid;gap:12px;margin-top:32px}.feature div{background:rgba(255,255,255,.12);padding:14px;border-radius:16px}.right{padding:46px}.right h2{font-size:30px;margin:0 0 6px}.muted{color:#64748b;margin-bottom:25px}.form-group{margin-bottom:16px}label{display:block;font-weight:800;margin-bottom:8px}input{width:100%;padding:14px;border:1px solid #cbd5e1;border-radius:16px;font-size:15px}input:focus{outline:3px solid rgba(37,99,235,.15);border-color:#2563eb}.btn{width:100%;border:0;border-radius:16px;padding:14px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:white;font-weight:900;cursor:pointer;font-size:15px}.alert{background:#fee2e2;color:#991b1b;padding:12px;border-radius:14px;margin-bottom:15px;font-weight:700}.akun{background:#f8fafc;border:1px solid #e2e8f0;border-radius:18px;padding:16px;margin-top:18px;font-size:14px;line-height:1.55}@media(max-width:820px){.wrap{grid-template-columns:1fr}.left{display:none}}
    </style>
</head>
<body>
<div class="wrap">
    <section class="left">
        <div class="logo">S</div>
        <h1>SIAKAD</h1>
        <p>Sistem Informasi Akademik Sederhana berbasis Laravel untuk mengelola dosen, mahasiswa, mata kuliah, jadwal, dan KRS.</p>
        <div class="feature">
            <div>✅ Login Admin & Mahasiswa</div>
            <div>✅ CRUD Data Akademik</div>
            <div>✅ KRS Online Mahasiswa</div>
        </div>
    </section>
    <section class="right">
        <h2>Login</h2>
        <div class="muted">Masuk ke dashboard SIAKAD</div>
        @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
        @if(session('success'))<div class="alert" style="background:#dcfce7;color:#166534">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('login.process') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button class="btn" type="submit">Masuk Sekarang</button>
        </form>
        <div class="akun">
            <b>Akun Admin</b><br>Email: admin@gmail.com<br>Password: password<br><br>
            <b>Akun Mahasiswa</b><br>Email: mahasiswa@gmail.com<br>Password: password
        </div>
    </section>
</div>
</body>
</html>
