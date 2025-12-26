<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - {{ $product->name }}</title>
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
    .menu a {
      text-decoration: none;
      color: var(--muted);
      font-weight: 500;
      padding: 0.35rem 0.8rem;
      border-radius: 999px;
      transition: all 0.2s ease;
    }
    .menu a:hover,
    .menu a.active { color: var(--text); background: rgba(168,85,247,0.18); border: 1px solid rgba(168,85,247,0.4); }
    .menu .btn { color: var(--text); border: 1px solid rgba(168,85,247,0.35); }
    .menu .btn.btn-primary { color: #0b1225; border: none; font-weight: 700; }
    .page { padding: 2rem 1.25rem 2.5rem; }
    .card {
      width: 100%;
      max-width: 960px;
      margin: 0 auto;
      background: var(--card);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 18px;
      padding: 1.25rem;
      box-shadow: 0 18px 40px rgba(0,0,0,0.35);
    }
    .header {
      display:flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1rem;
    }
    .btn-outline {
      color: var(--text);
      text-decoration: none;
      border: 1px solid rgba(255,255,255,0.1);
      padding: 0.55rem 0.9rem;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(11,18,37,0.8);
    }
    .layout {
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 1.25rem;
    }
    .layout img { width: 100%; border-radius: 14px; background: #0b1225; object-fit: cover; max-height: 360px; }
    @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
    label { color: var(--muted); font-weight: 600; display:block; margin-bottom: 0.3rem; }
    input, textarea {
      width: 100%;
      padding: 0.65rem 0.8rem;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.08);
      background: #0b1225;
      color: var(--text);
    }
    textarea { min-height: 90px; resize: vertical; }
    .pay-options { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px,1fr)); gap: 0.6rem; margin: 0.2rem 0 0.8rem; }
    .pay-option {
      border: 1px solid rgba(255,255,255,0.1);
      background: #0b1225;
      border-radius: 12px;
      padding: 0.6rem 0.75rem;
      color: var(--text);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      cursor: pointer;
      transition: border 0.2s ease, box-shadow 0.2s ease;
    }
    .pay-option input { accent-color: #a855f7; }
    .pay-option:hover { border-color: rgba(168,85,247,0.45); box-shadow: 0 10px 20px rgba(0,0,0,0.25); }
    .btn-primary {
      background: var(--accent);
      color: #0b1225;
      border: none;
      padding: 0.75rem 1.2rem;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 14px 32px rgba(88,28,135,0.35);
    }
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
      <div class="header">
        <h1 style="margin:0;">Checkout - {{ $product->name }}</h1>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
          <a class="btn-outline" href="{{ url('/products/'.$product->id) }}">Detail Produk</a>
        </div>
      </div>

      <div class="layout">
        <div>
          @php
            $img = $product->image_url;
            $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
          @endphp
          <img src="{{ $img && is_string($img) ? ($isUrl ? $img : asset($img)) : 'https://via.placeholder.com/600x420?text=Produk' }}" alt="{{ $product->name }}">
          <p style="margin:0.6rem 0 0; color:var(--muted);">
            @if($product->brand) <span style="font-weight:700; color:var(--text);">{{ $product->brand }}</span> @endif
            @if($product->price !== null) · Rp {{ number_format($product->price,0,',','.') }} @endif
          </p>
        </div>
        <div>
          <form method="GET" action="{{ route('products.payment', $product->id) }}">
            <div style="margin-bottom:0.9rem;">
              <label>Nama Lengkap</label>
              <input required>
            </div>
            <div style="margin-bottom:0.9rem;">
              <label>Email</label>
              <input type="email" required>
            </div>
            <div style="margin-bottom:0.9rem;">
              <label>Alamat</label>
              <textarea required></textarea>
            </div>
            <div style="margin-bottom:0.9rem;">
              <label>Catatan</label>
              <textarea placeholder="Catatan untuk penjual (opsional)"></textarea>
            </div>
            <div style="margin-bottom:0.9rem;">
              <label>Metode Pembayaran</label>
              <div class="pay-options">
                <label class="pay-option">
                  <input type="radio" name="method" value="ewallet" checked>
                  <span>Ewallet</span>
                </label>
                <label class="pay-option">
                  <input type="radio" name="method" value="debit">
                  <span>Debit</span>
                </label>
                <label class="pay-option">
                  <input type="radio" name="method" value="va">
                  <span>Virtual Akun</span>
                </label>
                <label class="pay-option">
                  <input type="radio" name="method" value="qris">
                  <span>QRIS</span>
                </label>
              </div>
            </div>
            <button class="btn-primary" type="submit">Lanjut ke Pembayaran</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  @include('partials.footer')
</body>
</html>

