<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MotorKu - Beranda</title>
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
      --pink: #fb7185;
      --accent: linear-gradient(135deg, #a855f7, #38bdf8);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
      background: radial-gradient(circle at 20% 20%, rgba(88,28,135,0.2), transparent 25%),
                  radial-gradient(circle at 80% 0%, rgba(56,189,248,0.2), transparent 25%),
                  var(--bg);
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
    .logo img {
      height: 44px;
      display: block;
      object-fit: contain;
    }
    .menu {
      display: flex;
      gap: 0.6rem;
      align-items: center;
    }
    .menu a {
      text-decoration: none;
      color: var(--muted);
      font-weight: 500;
      padding: 0.35rem 0.8rem;
      border-radius: 999px;
      transition: all 0.2s ease;
    }
    .menu a:hover,
    .menu a.active {
      color: var(--text);
      background: rgba(168,85,247,0.18);
      border: 1px solid rgba(168,85,247,0.4);
    }
    .menu .btn { color: var(--text); border: 1px solid rgba(168,85,247,0.35); }
    .menu .btn.btn-primary { color: #0b1225; border: none; font-weight: 700; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.65rem 1.1rem;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      color: var(--text);
      border: 1px solid rgba(168,85,247,0.4);
      background: rgba(17,24,39,0.8);
      transition: transform 0.2s ease, box-shadow 0.2s ease, border 0.2s;
    }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 25px rgba(0,0,0,0.25); }
    .btn-primary {
      background: var(--accent);
      color: #0b1225;
      border: none;
      box-shadow: 0 14px 35px rgba(88,28,135,0.35);
    }
    .hero {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      align-items: center;
      padding: 3.5rem 2.5rem 3rem;
    }
    .hero h1 {
      margin: 0 0 0.75rem;
      font-size: clamp(2.4rem, 4vw, 3rem);
      line-height: 1.1;
      color: #e5e7eb;
    }
    .hero h1 .highlight {
      background: var(--accent);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .hero p {
      margin: 0 0 1.5rem;
      color: var(--muted);
      line-height: 1.6;
    }
    .hero-actions {
      display: flex;
      gap: 0.8rem;
      flex-wrap: wrap;
    }
    .panel {
      background: linear-gradient(145deg, #0e152a, #0a1020);
      border: 1px solid rgba(255,255,255,0.04);
      border-radius: 24px;
      padding: 1.5rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.35);
      position: relative;
      overflow: hidden;
    }
    .panel::after {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 20% 20%, rgba(168,85,247,0.18), transparent 30%),
                  radial-gradient(circle at 80% 20%, rgba(56,189,248,0.18), transparent 25%);
      pointer-events: none;
    }
    .widget-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
      gap: 1rem;
      position: relative;
      z-index: 1;
    }
    .widget {
      background: #0c1326;
      border-radius: 16px;
      padding: 1rem;
      border: 1px solid rgba(255,255,255,0.05);
      color: var(--text);
      box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02);
      position: relative;
      overflow: hidden;
    }
    .widget h4 { margin: 0 0 0.3rem; font-size: 1rem; }
    .widget p { margin: 0; color: var(--muted); font-size: 0.9rem; }
    .pill {
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      padding: 0.35rem 0.65rem;
      border-radius: 999px;
      background: rgba(168,85,247,0.16);
      color: #e9d5ff;
      font-size: 0.85rem;
    }
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 240px));
      justify-content: center;
      gap: 1.4rem;
      padding: 0.5rem 0;
      max-width: 1100px;
      margin: 0 auto;
    }
    .product-card {
      position: relative;
      background: #111827;
      border: 1px solid rgba(255,255,255,0.06);
      border-radius: 18px;
      padding: 0.9rem 0.9rem 1rem;
      text-align: center;
      text-decoration: none;
      display: flex;
      flex-direction: column;
      gap: 0.4rem;
      color: var(--text);
      box-shadow: 0 14px 28px rgba(0,0,0,0.28);
      transition: transform 0.2s ease, box-shadow 0.2s ease, border 0.2s ease;
    }
    .product-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 18px 36px rgba(0,0,0,0.35);
      border-color: rgba(168,85,247,0.35);
    }
    .product-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 14px;
      background: #0b1225;
    }
    .product-card .name { color:var(--text); font-weight:700; font-size:1rem; margin:0.35rem 0 0; }
    .product-card .brand { color:var(--muted); font-size:0.9rem; margin:0; letter-spacing:0.01em; }
    .product-card .price { color:#cbd5e1; font-size:0.9rem; margin:0; }
    .product-card .price.soldout { color: var(--muted); }
    .product-card .actions { display:flex; flex-direction:column; gap:0.35rem; margin-top:0.25rem; }
    .product-card .cta,
    .product-card .secondary-btn {
      align-self: center;
      padding: 0.55rem 1.1rem;
      border-radius: 999px;
      font-weight: 700;
      border: none;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .product-card .cta {
      background: var(--accent);
      color: #0b1225;
    }
    .product-card .cta:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(88,28,135,0.35); }
    .product-card .secondary-btn {
      background: transparent;
      color: var(--text);
      border: 1px solid rgba(255,255,255,0.18);
    }
    .product-card .secondary-btn:hover { transform: translateY(-1px); box-shadow: 0 10px 20px rgba(0,0,0,0.25); }
    .soldout-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      background: rgba(248,113,113,0.9);
      color: #ffffff;
      font-weight: 700;
      font-size: 0.85rem;
      box-shadow: 0 8px 18px rgba(0,0,0,0.25);
    }
    footer {
      text-align: center;
      padding: 1.25rem;
      color: var(--muted);
      font-size: 0.95rem;
      border-top: 1px solid rgba(255,255,255,0.05);
      background: rgba(15,23,42,0.8);
      margin-top: 1rem;
    }
    @media (max-width: 700px) {
      nav { padding: 0.9rem 1.2rem; }
      .hero { padding: 2.5rem 1.2rem; }
    }
  </style>
</head>
  <body>
  <nav>
    <div class="logo">
      <img src="{{ asset('images/motorku-logo.png') }}" alt="MotorKu Logo">
    </div>
    <div class="menu">
      <a href="{{ url('/') }}" class="active">Home</a>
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

  <section class="hero" style="grid-template-columns: 1fr;">
    <div id="hero-slider" style="position: relative; border-radius: 18px; overflow: hidden; min-height: 320px;">
      @php
        // Gunakan gambar lokal di public/images (contoh: 1920x600)
        $slides = [
          asset('images/hero1.jpg'),
          asset('images/hero2.jpg'),
          asset('images/hero3.jpg'),
        ];
      @endphp
      <div class="slides" style="display: grid; grid-template-columns: repeat({{ count($slides) }}, 100%); transition: transform 0.6s ease;">
        @foreach($slides as $img)
          <div class="slide" style="min-height: 320px; position: relative;">
            <img src="{{ $img }}" alt="Hero Banner" style="width:100%; height:100%; object-fit:cover; display:block;">
          </div>
        @endforeach
      </div>
      <div class="hero-dots" style="position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%); display: flex; gap: 0.5rem;">
        @foreach($slides as $index => $slide)
          <button class="dot" data-index="{{ $index }}" style="width: 10px; height: 10px; border-radius: 999px; border: none; background: rgba(255,255,255,0.4); cursor: pointer;"></button>
        @endforeach
      </div>
    </div>
  </section>

  <section style="padding: 1rem 2rem 0;">
    <h2 style="color:#e5e7eb; margin: 0 0 1rem;">Showcase Produk</h2>
    <div class="product-grid">
      @php
        $items = \Illuminate\Support\Facades\DB::table('products')
          ->select('id','name','image_url','brand','price','status')
          ->latest()
          ->limit(12)
          ->get();
      @endphp
      @if($items->count())
        @foreach($items as $item)
          @php
            $img = $item->image_url;
            $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
            $isSoldOut = isset($item->status) && $item->status === 'soldout';
            $priceText = $isSoldOut
              ? 'Sold Out'
              : (is_numeric($item->price) ? 'Rp'.number_format($item->price, 0, ',', '.') : 'Harga belum tersedia');
          @endphp
          <div class="product-card">
            @if($isSoldOut)
              <div class="soldout-badge">Sold Out</div>
            @endif
            <img src="{{ $img && is_string($img) ? ($isUrl ? $img : asset($img)) : 'https://via.placeholder.com/200x120?text=Motor' }}" alt="{{ $item->name }}">
            <p class="name">{{ $item->name }}</p>
            @if($item->brand)
              <p class="brand">{{ $item->brand }}</p>
            @endif
            <p class="price">{{ $priceText }}</p>
            <div class="actions">
              <a class="secondary-btn" href="{{ route('products.show', $item->id) }}">Lihat Produk</a>
            </div>
          </div>
        @endforeach
      @else
        <div style="grid-column: 1 / -1; text-align:center; color:#94a3b8;">Belum ada produk di database.</div>
      @endif
    </div>
  </section>

  <script>
    (() => {
      const slider = document.querySelector('#hero-slider .slides');
      const dots = document.querySelectorAll('#hero-slider .dot');
      if (!slider || dots.length === 0) return;
      let index = 0;
      const total = dots.length;

      const setActive = () => {
        slider.style.transform = `translateX(-${index * 100}%)`;
        dots.forEach((dot, i) => {
          dot.style.background = i === index ? 'white' : 'rgba(255,255,255,0.4)';
          dot.style.width = i === index ? '22px' : '10px';
        });
      };

      dots.forEach(dot => {
        dot.addEventListener('click', () => {
          index = Number(dot.dataset.index);
          setActive();
        });
      });

      let timer = setInterval(() => {
        index = (index + 1) % total;
        setActive();
      }, 5000);

      const sliderContainer = document.getElementById('hero-slider');
      sliderContainer?.addEventListener('mouseenter', () => clearInterval(timer));
      sliderContainer?.addEventListener('mouseleave', () => {
        timer = setInterval(() => {
          index = (index + 1) % total;
          setActive();
        }, 5000);
      });

      setActive();
    })();
  </script>

  @include('partials.footer')
</body>
</html>
