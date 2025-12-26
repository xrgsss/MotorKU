<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MotorKu - Profil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #0f172a;
      --panel: #0b1225;
      --card: #111827;
      --text: #e2e8f0;
      --muted: #94a3b8;
      --accent: linear-gradient(135deg, #a855f7, #38bdf8);
      --border: rgba(255,255,255,0.08);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
      background: radial-gradient(circle at 20% 20%, rgba(88,28,135,0.18), transparent 30%),
                  radial-gradient(circle at 80% 0%, rgba(56,189,248,0.18), transparent 30%),
                  var(--bg);
      color: var(--text);
      padding: 1.25rem;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .backdrop {
      position: fixed;
      inset: 0;
      backdrop-filter: blur(10px);
      background: rgba(0,0,0,0.15);
      z-index: 0;
    }
    .modal {
      position: relative;
      width: min(760px, 92vw);
      max-height: 86vh;
      background: rgba(12,19,38,0.92);
      border-radius: 14px;
      box-shadow: 0 18px 38px rgba(0,0,0,0.35);
      padding: 0.9rem;
      z-index: 1;
      overflow: hidden;
    }
    .close-btn {
      position: absolute;
      top: 0.6rem;
      right: 0.6rem;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: #0b1225;
      color: #e2e8f0;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background 0.15s, transform 0.15s;
    }
    .close-btn:hover { background: rgba(168,85,247,0.2); transform: scale(1.03); }
    .layout {
      display: grid;
      grid-template-columns: 220px 1fr;
      gap: 0.75rem;
      width: 100%;
      height: 100%;
      align-items: stretch;
    }
    .sidebar, .content {
      background: rgba(17,24,39,0.94);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: 0 12px 28px rgba(0,0,0,0.28);
    }
    .sidebar {
      padding: 1.1rem 0.9rem;
      display: flex;
      flex-direction: column;
      align-items: center;
      height: 100%;
      overflow: hidden;
      gap: 0.5rem;
    }
    .avatar {
      width: 120px; height: 120px;
      border-radius: 50%;
      background: var(--panel);
      border: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center;
      font-size: 32px; color: #38bdf8;
      margin: 0 auto 0.75rem;
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.03);
    }
    .sidebar h3 { margin: 0; text-align: center; font-size: 1.05rem; }
    .sidebar p { margin: 0.1rem 0 1rem; text-align: center; color: var(--muted); font-size: 0.95rem; }
    .menu { display: flex; flex-direction: column; gap: 0.35rem; }
    .menu a {
      text-decoration: none;
      color: var(--text);
      padding: 0.65rem 0.9rem;
      border-radius: 10px;
      display: flex;
      align-items: center;
      gap: 0.6rem;
      border: 1px solid transparent;
      transition: background 0.15s, border 0.15s;
    }
    .menu a.active {
      background: var(--accent);
      color: #0b1225;
      border: none;
      font-weight: 700;
    }
    .menu a:hover { background: rgba(168,85,247,0.12); border-color: var(--border); }
    .sidebar form {
      width: 100%;
      margin: 0;
      margin-top: auto;
      display: flex;
      justify-content: center;
    }
    .logout-btn {
      width: 70%;
      text-align: center;
      border: none;
      background: var(--accent);
      color: #0b1225;
      padding: 0.6rem 0.8rem;
      height: 40px;
      border-radius: 10px;
      cursor: pointer;
      box-sizing: border-box;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      letter-spacing: 0.2px;
    }
    .content {
      padding: 1rem 1.1rem;
      display: flex;
      flex-direction: column;
      height: 100%;
    }
    .content h2 { margin: 0 0 1rem; }
    form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1rem;
      flex: 1;
      overflow-y: auto;
      padding-right: 0.25rem;
    }
    .field { display: flex; flex-direction: column; gap: 0.35rem; }
    label { font-weight: 600; }
    input, select {
      padding: 0.7rem 0.8rem;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--panel);
      color: var(--text);
      font-size: 0.95rem;
    }
    .full { grid-column: 1 / -1; }
    .actions {
      grid-column: 1 / -1;
      display: flex;
      justify-content: flex-start;
      gap: 0.7rem;
    }
    .btn {
      border: none;
      padding: 0.8rem 1.2rem;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
    }
    .btn-primary { background: var(--accent); color: #0b1225; }
    .btn-ghost { background: transparent; color: var(--text); border: 1px solid var(--border); }
    @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="backdrop" aria-hidden="true"></div>
  <div class="modal">
    <a href="{{ url('/') }}" class="close-btn">×</a>
    <div class="layout">
    <aside class="sidebar">
      <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
      <h3>{{ auth()->user()->name ?? '-' }}</h3>
      <p>{{ auth()->user()->email ?? '-' }}</p>
      <div class="menu"></div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
      </form>
    </aside>

    <section class="content">
      <h2>Profile Info</h2>
      <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div class="field">
          <label>Nama Lengkap</label>
          <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}">
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}">
        </div>
        <div class="field">
          <label>WhatsApp</label>
          <input type="text" name="whatsapp" value="{{ old('whatsapp', auth()->user()->whatsapp ?? '') }}" placeholder="628xxxxxxxxxx">
        </div>
        <!-- Tempat dan tanggal lahir dihapus -->
        <div class="field full">
          <label>Alamat Lengkap</label>
          <input type="text" name="alamat" value="{{ old('alamat', auth()->user()->alamat ?? '') }}" placeholder="Alamat">
        </div>
        <div class="field">
          <label>Password Baru</label>
          <input type="password" name="password" placeholder="Minimal 8 karakter">
        </div>
        <div class="field">
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" placeholder="Ulangi password">
        </div>
        <div class="actions">
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
        @if (session('status'))
          <p style="grid-column: 1 / -1; color: #34d399; margin: 0;">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
          <p style="grid-column: 1 / -1; color: #f87171; margin: 0;">{{ $errors->first() }}</p>
        @endif
      </form>
    </section>
    </div>
  </div>
</body>
</html>
