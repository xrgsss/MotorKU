<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MotorKu - Katalog Motor</title>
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
      background: radial-gradient(circle at 15% 20%, rgba(88,28,135,0.18), transparent 25%),
                  radial-gradient(circle at 80% 0%, rgba(56,189,248,0.2), transparent 25%),
                  var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2.5rem;
      backdrop-filter: blur(10px);
      background: rgba(17,24,39,0.7);
      border-bottom: 1px solid rgba(255,255,255,0.05);
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .logo img {
      height: 44px;
      display: block;
      object-fit: contain;
    }
    .menu {
      display: flex;
      gap: 1.1rem;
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
    .hero {
      padding: 2.5rem 2.5rem 1.5rem;
      text-align: center;
    }
    .hero h1 { margin: 0 0 0.5rem; font-size: clamp(2rem, 4vw, 2.6rem); color: #e5e7eb; }
    .hero p { margin: 0 0 1.25rem; color: var(--muted); }
    .filters {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
      justify-content: center;
      margin-top: 1rem;
    }
    .filters input,
    .filters select {
      background: rgba(17,24,39,0.9);
      border: 1px solid rgba(255,255,255,0.08);
      color: var(--text);
      padding: 0.65rem 0.9rem;
      border-radius: 12px;
      min-width: 200px;
    }
    .btn {
      border: none;
      cursor: pointer;
      padding: 0.7rem 1.2rem;
      border-radius: 12px;
      font-weight: 600;
      color: #0b1225;
      background: var(--accent);
      box-shadow: 0 12px 30px rgba(88,28,135,0.35);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 14px 32px rgba(88,28,135,0.4); }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.2rem;
      padding: 0 2rem 2.5rem;
      justify-items: center;
    }
    .motor-card {
      position: relative;
      width: 240px;
      background: #0f172a;
      border-radius: 18px;
      padding: 1rem;
      box-shadow: 0 14px 28px rgba(0,0,0,0.28);
      border: 1px solid rgba(255,255,255,0.08);
      transition: transform 0.2s ease, border 0.2s;
    }
    .motor-card:hover { transform: translateY(-4px); border-color: rgba(168,85,247,0.4); }
    .motor-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 0.7rem;
      background: #0b1225;
    }
    .motor-card h3 {
      margin: 0 0 0.25rem;
      font-size: 1.05rem;
      color: #e5e7eb;
      text-align: center;
      letter-spacing: 0.02em;
    }
    .motor-card .brand {
      margin: 0 0 0.25rem;
      color: #cbd5e1;
      text-align: center;
      letter-spacing: 0.08em;
      font-size: 0.9rem;
    }
    .motor-card p { margin: 0.2rem 0; color: var(--muted); text-align: center; }
    .pill {
      display: inline-block;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      background: rgba(168,85,247,0.16);
      color: #e9d5ff;
      font-size: 0.85rem;
      margin-right: 0.4rem;
    }
    .price {
      font-weight: 700;
      color: var(--blue);
      margin-top: 0.4rem;
      text-align: center;
    }
    .price.soldout { color: var(--muted); }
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
    .cta {
      margin-top: 0.6rem;
      display: inline-flex;
      justify-content: center;
      align-items: center;
      gap: 0.4rem;
      width: 100%;
      padding: 0.65rem 0.9rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.2);
      color: #e5e7eb;
      font-weight: 700;
      text-decoration: none;
      background: rgba(17,24,39,0.75);
      transition: transform 0.15s ease, box-shadow 0.15s ease, border 0.15s ease;
    }
    .cta:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 24px rgba(0,0,0,0.25);
      border-color: rgba(168,85,247,0.5);
    }
    footer {
      text-align: center;
      padding: 1rem;
      background: rgba(15,23,42,0.85);
      color: var(--muted);
      border-top: 1px solid rgba(255,255,255,0.05);
    }
    @media (max-width: 640px) {
      nav { padding: 0.9rem 1.2rem; }
      .hero { padding: 2rem 1.2rem 1rem; }
      .container { padding: 0 1.2rem 2rem; }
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
      <a href="{{ url('/motor') }}" class="active">Motor</a>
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

  <header class="hero">
    <h1>Katalog Motor</h1>
    <p>Telusuri motor impianmu dengan filter merk dan tipe pada tampilan neon futuristik.</p>
    <div class="filters">
      <input type="text" id="search" placeholder="Cari merk motor...">
      <select id="category">
        <option value="">Semua Tipe</option>
        <option value="matic">Matic</option>
        <option value="sport">Sport</option>
        <option value="naked">Naked</option>
        <option value="bebek">Bebek</option>
        <option value="adventure">Adventure</option>
      </select>
      <button id="btnSearch" class="btn">Cari</button>
    </div>
  </header>

  <main id="motor-list" class="container">
    @if(isset($motors) && $motors->count())
      @foreach($motors as $motor)
        @php
          $isSoldOut = strtolower($motor->status ?? '') === 'soldout';
          $priceText = $isSoldOut
            ? 'Sold Out'
            : (\is_numeric($motor->price) ? 'Rp'.number_format($motor->price, 0, ',', '.') : 'Harga belum tersedia');
        $img = $motor->image_url;
        $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
        $resolvedImg = $img && is_string($img)
          ? ($isUrl ? $img : asset($img))
          : 'https://via.placeholder.com/250x180?text=Motor';
      @endphp
      <div class="motor-card">
        @if($isSoldOut)
          <div class="soldout-badge">Sold Out</div>
        @endif
        <img src="{{ $resolvedImg }}" alt="{{ $motor->name ?? 'Motor' }}">
        <h3>{{ strtoupper($motor->name ?? 'Tanpa nama') }}</h3>
        <p class="brand">{{ strtoupper($motor->brand ?? 'Brand tidak diketahui') }}</p>
        <p class="price {{ $isSoldOut ? 'soldout' : '' }}">{{ $priceText }}</p>
        <a class="cta" href="{{ route('products.show', $motor->id) }}">Lihat Produk</a>
      </div>
      @endforeach
    @else
      <p style="grid-column:1/-1;text-align:center;color:var(--muted);">Tidak ada motor ditemukan.</p>
    @endif
  </main>

  @include('partials.footer')

  <script>
    const motors = @json($motors ?? []);
    const motorList = document.getElementById("motor-list");
    const btnSearch = document.getElementById("btnSearch");
    const inputSearch = document.getElementById("search");
    const categorySelect = document.getElementById("category");

    const formatPrice = (price) => {
      const parsed = Number(price);
      if (Number.isNaN(parsed)) return "Harga belum tersedia";
      return `Rp ${parsed.toLocaleString("id-ID")}`;
    };

    const resolveImage = (path) => {
      if (!path) return "https://via.placeholder.com/250x180?text=Motor";
      if (path.startsWith("http://") || path.startsWith("https://")) return path;
      return `/${path.replace(/^\\//, "")}`;
    };

    const productUrl = (id) => `${window.location.origin}/products/${id}`;

    const renderMotors = (list) => {
      motorList.innerHTML = "";
      if (!list.length) {
        motorList.innerHTML = "<p>Tidak ada motor ditemukan.</p>";
        return;
      }

      list.forEach((motor) => {
        const isSoldOut = (motor.status || "").toLowerCase() === "soldout";
          const priceText = isSoldOut ? "Sold Out" : formatPrice(motor.price);
        const card = document.createElement("div");
        card.className = "motor-card";
        card.innerHTML = `
          ${isSoldOut ? '<div class="soldout-badge">Sold Out</div>' : ""}
          <img src="${resolveImage(motor.image_url)}" alt="${motor.name || "Motor"}">
          <h3>${(motor.name || "Tanpa nama").toUpperCase()}</h3>
          <p class="brand">${(motor.brand || "Brand tidak diketahui").toUpperCase()}</p>
          <p class="price ${isSoldOut ? "soldout" : ""}">${priceText}</p>
          <a class="cta" href="${productUrl(motor.id)}">Lihat Produk</a>
        `;
        motorList.appendChild(card);
      });
    };

    const filterMotors = () => {
      const keyword = inputSearch.value.trim().toLowerCase();
      const category = categorySelect.value.toLowerCase();

      const filtered = motors.filter((motor) => {
        const brandMatch = (motor.brand || "").toLowerCase().includes(keyword);
        const nameMatch = (motor.name || "").toLowerCase().includes(keyword);
        const categoryMatch = category
          ? (motor.type || "").toLowerCase() === category
          : true;
        return (brandMatch || nameMatch) && categoryMatch;
      });

      renderMotors(filtered);
    };

    btnSearch.addEventListener("click", filterMotors);
    inputSearch.addEventListener("keydown", (e) => {
      if (e.key === "Enter") filterMotors();
    });

    renderMotors(motors);
  </script>
</body>
</html>
