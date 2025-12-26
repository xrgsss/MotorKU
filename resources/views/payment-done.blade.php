<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran Selesai - {{ $product->name }}</title>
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
      --accent: linear-gradient(135deg, #a855f7, #38bdf8);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
    nav {
      position: sticky;
      top: 0;
      z-index: 10;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2.5rem;
      backdrop-filter: blur(10px);
      background: rgba(17,24,39,0.7);
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .logo img { height: 44px; display: block; object-fit: contain; }
    .menu { display: flex; gap: 0.6rem; align-items: center; }
    .menu a { text-decoration: none; color: var(--muted); font-weight: 500; padding: 0.35rem 0.8rem; border-radius: 999px; transition: all 0.2s ease; }
    .menu a:hover,
    .menu a.active { color: var(--text); background: rgba(168,85,247,0.18); border: 1px solid rgba(168,85,247,0.4); }
    .menu .btn { color: var(--text); border: 1px solid rgba(168,85,247,0.35); }
    .menu .btn.btn-primary { color: #0b1225; border: none; font-weight: 700; }
    .page { padding: 2rem 1.25rem 2.5rem; display: flex; justify-content: center; }
    .card {
      width: 100%;
      max-width: 760px;
      background: var(--card);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 16px;
      padding: 1.5rem;
      box-shadow: 0 18px 40px rgba(0,0,0,0.35);
      text-align: center;
    }
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.4rem 0.75rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(52,211,153,0.18);
      color: #bbf7d0;
      font-weight: 700;
      margin-bottom: 0.8rem;
    }
    .btn-outline {
      color: var(--text);
      text-decoration: none;
      border: 1px solid rgba(255,255,255,0.1);
      padding: 0.6rem 1rem;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(11,18,37,0.8);
      margin-top: 1rem;
    }
    h1 { margin: 0 0 0.5rem; }
    p { margin: 0.35rem 0; color: var(--muted); }
  </style>
</head>
<body>
  <nav>
    <div class="logo">
      <img src="{{ asset('images/motorku-logo.png') }}" alt="MotorKu Logo">
    </div>
    <div class="menu">
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/motor') }}">Motor</a>
      @guest
        <a class="btn" href="{{ url('/login') }}">Login</a>
        <a class="btn btn-primary" href="{{ url('/register') }}">Register</a>
      @endguest
      @auth
        @if(auth()->user()->email === 'admin@gmail.com')
          <a href="{{ url('/dashboard') }}">Dashboard</a>
        @endif
        <a class="btn btn-primary" href="{{ url('/profile') }}">Profile</a>
      @endauth
    </div>
  </nav>

  <div class="page">
    <div class="card">
      <div class="badge">Pembayaran Berhasil</div>
      <h1>Terima kasih!</h1>
      <p>Pembayaran untuk <strong>{{ $product->name }}</strong> telah diproses.</p>
      <p>Detail produk: @if($product->brand)<strong>{{ $product->brand }}</strong> · @endif @if($product->price !== null)Rp {{ number_format($product->price,0,',','.') }}@else Harga belum tersedia @endif</p>
      <div style="margin-top:1rem; display:flex; justify-content:center; gap:0.7rem; flex-wrap:wrap;">
        <a class="btn-outline" href="{{ url('/motor') }}">Kembali ke Katalog</a>
        <a class="btn-outline" href="{{ url('/') }}">Ke Beranda</a>
      </div>
    </div>
  </div>

  @include('partials.footer')
</body>
</html>
