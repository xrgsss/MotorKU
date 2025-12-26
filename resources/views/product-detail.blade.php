<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $product->name }} - MotorKu</title>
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
      max-width: 1100px;
      margin: 0 auto;
      background: var(--card);
      border: 1px solid rgba(255,255,255,0.05);
      border-radius: 20px;
      padding: 1.5rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.35);
    }
    .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.25rem;
    }
    .btn-outline {
      color: var(--text);
      text-decoration: none;
      border: 1px solid rgba(255,255,255,0.08);
      padding: 0.55rem 0.9rem;
      border-radius: 10px;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      background: rgba(11,18,37,0.8);
    }
    .layout { display: grid; grid-template-columns: 1fr 1.2fr; gap: 1.25rem; }
    .layout img { width: 100%; border-radius: 14px; background: #0b1225; object-fit: cover; max-height: 420px; }
    @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
    h1 { margin: 0 0 0.6rem; }
    .muted { color: var(--muted); margin: 0.15rem 0; }
    .pill {
      display: inline-flex;
      align-items: center;
      padding: 0.3rem 0.7rem;
      border-radius: 999px;
      background: rgba(168,85,247,0.15);
      color: #e9d5ff;
      font-size: 0.9rem;
      margin-right: 0.35rem;
    }
    .status-pill {
      padding: 0.4rem 0.8rem;
      border-radius: 999px;
      font-weight: 700;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }
    .status-ready { background: rgba(52,211,153,0.2); color: #bbf7d0; border: 1px solid rgba(52,211,153,0.35); }
    .status-soldout { background: rgba(248,113,113,0.2); color: #fecdd3; border: 1px solid rgba(248,113,113,0.35); }
    .price { font-size: 1.4rem; font-weight: 700; margin: 0.5rem 0 0.8rem; color: #38bdf8; }
    .actions { display:flex; flex-wrap: wrap; gap: 0.55rem; margin: 0.6rem 0; }
    .btn-primary {
      border: none;
      padding: 0.65rem 1rem;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      background: var(--accent);
      color: #0b1225;
      box-shadow: 0 12px 30px rgba(88,28,135,0.35);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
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
      <div class="top">
        <h1 style="margin:0;">{{ $product->name }}</h1>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
          @php $status = $product->status ?? 'ready'; @endphp
          <span class="status-pill {{ $status === 'soldout' || $status === 'souldout' ? 'status-soldout' : 'status-ready' }}">
            {{ ($status === 'soldout' || $status === 'souldout') ? 'Souldout' : 'Ready' }}
          </span>
        </div>
      </div>

      <div class="layout">
        <div>
          @php
            $img = $product->image_url;
            $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
          @endphp
          <img src="{{ $img && is_string($img) ? ($isUrl ? $img : asset($img)) : 'https://via.placeholder.com/600x420?text=Produk' }}" alt="{{ $product->name }}">
        </div>
        <div>
          @if($product->brand)
            <div class="pill">{{ $product->brand }}</div>
          @endif
          @if($product->type)
            <div class="pill" style="background: rgba(56,189,248,0.18); color:#bae6fd;">{{ $product->type }}</div>
          @endif
          @if($product->year)
            <div class="pill" style="background: rgba(251,113,133,0.16); color:#fecdd3;">{{ $product->year }}</div>
          @endif
          <div class="price">
            @if(!is_null($product->price))
              Rp {{ number_format($product->price, 0, ',', '.') }}
            @else
              Harga belum tersedia
            @endif
        </div>
        @php $isSoldout = ($status === 'soldout' || $status === 'souldout'); @endphp
        <div class="actions">
          @if($isSoldout)
            <span class="btn-primary" style="pointer-events:none; opacity:0.6;">Soldout</span>
          @else
            <a class="btn-primary" href="{{ route('products.checkout', $product->id) }}">Checkout</a>
          @endif
        </div>
          @if($product->description)
            <p class="muted">{{ $product->description }}</p>
          @else
            <p class="muted">Belum ada deskripsi untuk produk ini.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
  @include('partials.footer')
</body>
</html>
