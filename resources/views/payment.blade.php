<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pembayaran - {{ $product->name }}</title>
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
    .layout {
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 1rem;
    }
    .layout img { width: 100%; border-radius: 12px; background: #0b1225; object-fit: cover; max-height: 280px; }
    @media (max-width: 900px) { .layout { grid-template-columns: 1fr; } }
    .pay-detail {
      margin-top: 0.6rem;
      padding: 0.85rem 0.9rem;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 12px;
      background: #0b1225;
      color: var(--muted);
      line-height: 1.5;
    }
    .pay-detail strong { color: var(--text); }
    .qris-box {
      margin-top: 0.6rem;
      padding: 0.9rem;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 14px;
      background: #0b1225;
    }
    .qr-placeholder {
      width: 180px;
      height: 180px;
      border-radius: 12px;
      background: linear-gradient(45deg, #0f172a 25%, #e2e8f0 25%, #e2e8f0 50%, #0f172a 50%, #0f172a 75%, #e2e8f0 75%, #e2e8f0 100%);
      background-size: 40px 40px;
      margin: 0 auto 0.8rem;
      position: relative;
      overflow: hidden;
    }
    .qr-placeholder::after {
      content: '';
      position: absolute;
      inset: 12px;
      border: 6px solid #0b1225;
      border-radius: 8px;
    }
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      padding: 0.4rem 0.75rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.08);
      background: rgba(168,85,247,0.18);
      color: var(--text);
      font-weight: 700;
      margin-bottom: 0.6rem;
    }
    .pay-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.6rem;
      flex-wrap: wrap;
      margin-bottom: 0.6rem;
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
    .btn-primary {
      border: none;
      padding: 0.7rem 1.1rem;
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
      <h1 style="margin:0 0 0.6rem;">Pembayaran - {{ $product->name }}</h1>
      <div class="layout" style="margin-top:0.8rem;">
        <div>
          @php
            $img = $product->image_url;
            $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
          @endphp
          <img src="{{ $img && is_string($img) ? ($isUrl ? $img : asset($img)) : 'https://via.placeholder.com/600x420?text=Produk' }}" alt="{{ $product->name }}">
          <p style="margin:0.6rem 0 0; color:var(--muted);">
            @if($product->brand) <span style="font-weight:700; color:var(--text);">{{ $product->brand }}</span> @endif
            @if($product->price !== null) • Rp {{ number_format($product->price,0,',','.') }} @endif
          </p>
        </div>
        <div>
          @php
            $labels = ['ewallet' => 'Ewallet', 'debit' => 'Debit', 'va' => 'Virtual Akun', 'qris' => 'QRIS'];
            $methodLabel = $labels[$method] ?? 'Ewallet';
          @endphp
          <div class="pay-header">
            <div class="badge">Metode: {{ $methodLabel }}</div>
            <a class="btn-outline" href="{{ route('products.checkout', $product->id) }}?method={{ $method }}">← Kembali ke Checkout</a>
          </div>
          @if($method === 'ewallet')
            <div class="pay-detail">
              <strong>Ewallet</strong> (OVO / GoPay / Dana).<br>
              Salin nomor ini: <strong>0812-0000-1234</strong>, lalu konfirmasi pembayaran.
            </div>
          @elseif($method === 'debit')
            <div class="pay-detail">
              <strong>Debit</strong> Kartu Visa/Master.<br>
              Masukkan 16 digit kartu, tanggal kadaluarsa, dan CVV di langkah berikutnya.
            </div>
          @elseif($method === 'va')
            <div class="pay-detail">
              <strong>Virtual Akun</strong> Bank BCA / BRI / Mandiri.<br>
              VA contoh: <strong>8808 1234 5678 9012</strong>. Bayar via ATM / m-banking.
            </div>
          @else
            <div class="qris-box" aria-live="polite">
              <div class="qr-placeholder" role="img" aria-label="QRIS simulasi"></div>
              <p style="margin:0; color:var(--muted); text-align:center;">Scan QR ini dengan aplikasi pembayaran untuk simulasi QRIS.</p>
            </div>
          @endif
          <div style="margin-top:1rem; display:flex; gap:0.6rem; flex-wrap:wrap;">
            <a class="btn-primary" href="{{ route('products.payment.done', $product->id) }}">Selesai</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  @include('partials.footer')
</body>
</html>
