<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MotorKu - Register</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #0f172a;
      --card: #111827;
      --panel: #0b1225;
      --text: #e2e8f0;
      --muted: #94a3b8;
      --purple: #a855f7;
      --blue: #38bdf8;
      --accent: linear-gradient(135deg, #a855f7, #38bdf8);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
      background: radial-gradient(circle at 15% 20%, rgba(88,28,135,0.2), transparent 25%),
                  radial-gradient(circle at 80% 0%, rgba(56,189,248,0.2), transparent 25%),
                  var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 1.5rem;
    }
    .card {
      width: min(520px, 100%);
      background: linear-gradient(160deg, rgba(17,24,39,0.95), rgba(12,19,38,0.95));
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 24px;
      padding: 2rem;
      box-shadow: 0 24px 60px rgba(0,0,0,0.35);
      position: relative;
      overflow: hidden;
    }
    .card::after {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 20% 20%, rgba(168,85,247,0.18), transparent 30%),
                  radial-gradient(circle at 90% 10%, rgba(56,189,248,0.18), transparent 25%);
      pointer-events: none;
    }
    .card h1 { margin: 0 0 0.25rem; font-size: 1.9rem; color: #e5e7eb; position: relative; z-index: 1; }
    .card p { margin: 0 0 1.5rem; color: var(--muted); position: relative; z-index: 1; }
    .form-group { margin-bottom: 1rem; position: relative; z-index: 1; }
    label { display: block; margin-bottom: 0.35rem; color: var(--text); font-weight: 600; }
    input {
      width: 100%;
      padding: 0.75rem 0.9rem;
      border-radius: 12px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(17,24,39,0.85);
      color: var(--text);
      font-size: 1rem;
    }
    .actions {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 0.7rem;
      position: relative;
      z-index: 1;
    }
    .btn {
      display: inline-flex;
      justify-content: center;
      gap: 0.5rem;
      padding: 0.8rem 1.2rem;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 700;
      border: none;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn:hover { transform: translateY(-1px); }
    .btn-primary {
      background: var(--accent);
      color: #0b1225;
      box-shadow: 0 12px 28px rgba(88,28,135,0.35);
    }
    .link {
      color: var(--muted);
      text-decoration: none;
      font-weight: 600;
    }
    .link:hover { color: var(--text); }
  </style>
</head>
<body>
  <div class="card">
    <h1>Daftar Akun</h1>
    <p>Buat akun baru untuk menyimpan favorit dan akses katalog.</p>
    <form method="POST" action="{{ route('register.perform') }}">
      @csrf
      <div class="form-group">
        <label for="name">Nama</label>
        <input id="name" name="name" type="text" placeholder="Nama lengkap" required value="{{ old('name') }}">
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="nama@mail.com" required value="{{ old('email') }}">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="••••••••" required>
      </div>
      <div class="form-group">
        <label for="confirm">Konfirmasi Password</label>
        <input id="confirm" name="password_confirmation" type="password" placeholder="Ulangi password" required>
      </div>
      <div class="actions">
        <button class="btn btn-primary" type="submit">Register</button>
        <a class="link" href="{{ url('/login') }}">Sudah punya akun? Login</a>
      </div>
      @if ($errors->any())
        <p style="color:#f87171; margin-top:0.9rem;">{{ $errors->first() }}</p>
      @endif
    </form>
  </div>
</body>
</html>
