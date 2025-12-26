<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <style>
    :root {
      --bg: #0f172a;
      --panel: #111827;
      --border: rgba(255,255,255,0.08);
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
      padding: 2rem;
    }
    h1 { margin-top: 0; }
    .card {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      box-shadow: 0 18px 38px rgba(0,0,0,0.35);
      margin-bottom: 1.5rem;
    }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; }
    label { display: block; margin-bottom: 0.3rem; color: var(--muted); font-weight: 600; }
    input, textarea {
      width: 100%;
      padding: 0.65rem 0.8rem;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: #0b1225;
      color: var(--text);
    }
    textarea { min-height: 80px; resize: vertical; }
    .btn {
      border: none;
      padding: 0.75rem 1rem;
      border-radius: 10px;
      font-weight: 700;
      cursor: pointer;
      background: var(--accent);
      color: #0b1225;
      box-shadow: 0 12px 30px rgba(88,28,135,0.35);
    }
    table { width: 100%; border-collapse: collapse; color: var(--text); }
    th, td { padding: 0.65rem; border-bottom: 1px solid var(--border); text-align: left; vertical-align: middle; }
    .actions { display: flex; gap: 0.4rem; align-items: center; }
    .btn-outline {
      background: transparent;
      color: var(--text);
      border: 1px solid var(--border);
      padding: 0.5rem 0.8rem;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }
    .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
    .toast {
      position: fixed;
      bottom: 1.5rem;
      right: 1.5rem;
      background: #0b1225;
      border: 1px solid var(--border);
      color: var(--text);
      padding: 1rem 1.2rem;
      border-radius: 12px;
      box-shadow: 0 18px 38px rgba(0,0,0,0.45);
      max-width: 320px;
      display: none;
      opacity: 0;
      transition: opacity 0.25s ease, transform 0.25s ease;
      transform: translateY(10px);
      z-index: 1000;
    }
    .toast.show {
      display: block;
      opacity: 1;
      transform: translateY(0);
    }
    .toast.success { border-color: #34d39966; color: #bbf7d0; }
    .toast.error { border-color: #f8717166; color: #fecdd3; }
    .inline-input, .inline-select {
      width: 100%;
      padding: 0.45rem 0.6rem;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: #0b1225;
      color: var(--text);
      font-size: 0.95rem;
    }
    .inline-file {
      width: 100%;
      color: var(--muted);
      font-size: 0.85rem;
      margin-top: 0.25rem;
    }
    .img-preview {
      width: 60px;
      height: 40px;
      object-fit: cover;
      border-radius: 6px;
      display: block;
      margin-bottom: 0.25rem;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="top-bar" style="margin-bottom:0.8rem;">
      <h2 style="margin:0;">Tambah Produk</h2>
      <a class="btn-outline" href="{{ url('/') }}"><- Home</a>
    </div>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="grid">
        <div>
          <label>Nama</label>
          <input name="name" required>
        </div>
        <div>
          <label>Brand</label>
          <input name="brand">
        </div>
        <div>
          <label>Tipe</label>
          <input name="type">
        </div>
        <div>
          <label>Tahun</label>
          <input name="year" type="number" min="1900" max="{{ date('Y')+1 }}">
        </div>
        <div>
          <label>Harga</label>
          <input name="price" type="number" min="0" step="0.01">
        </div>
        <div>
          <label>Gambar (.jpg/.png)</label>
          <input type="file" name="image" accept=".jpg,.jpeg,.png">
        </div>
      </div>
      <div style="margin-top:0.8rem;">
        <label>Deskripsi</label>
        <textarea name="description"></textarea>
      </div>
      <button class="btn" type="submit" style="margin-top:0.8rem;">Simpan</button>
    </form>
  </div>

  <div class="card">
    <h2 style="margin-top:0;">Daftar Produk</h2>
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Brand</th>
          <th>Tipe</th>
          <th>Harga</th>
          <th>Image URL</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $product)
          <tr>
            <td><input class="inline-input" form="update-{{ $product->id }}" name="name" value="{{ $product->name }}" required></td>
            <td><input class="inline-input" form="update-{{ $product->id }}" name="brand" value="{{ $product->brand }}"></td>
            <td><input class="inline-input" form="update-{{ $product->id }}" name="type" value="{{ $product->type }}"></td>
            <td><input class="inline-input" form="update-{{ $product->id }}" name="price" type="number" min="0" step="0.01" value="{{ $product->price }}"></td>
            <td style="max-width:180px;">
              @php
                $img = $product->image_url;
                $isUrl = is_string($img) && (str_starts_with($img, 'http://') || str_starts_with($img, 'https://'));
              @endphp
              @if(!empty($img) && is_string($img))
                <img class="img-preview" src="{{ $isUrl ? $img : asset($img) }}" alt="{{ $product->name }}">
              @else
                <span style="color:var(--muted);">Tidak ada</span>
              @endif
              <input class="inline-file" form="update-{{ $product->id }}" type="file" name="image" accept=".jpg,.jpeg,.png">
            </td>
            <td>
              <select class="inline-select" form="update-{{ $product->id }}" name="status">
                <option value="ready" {{ $product->status === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="soldout" {{ $product->status === 'soldout' ? 'selected' : '' }}>Soldout</option>
              </select>
              <input form="update-{{ $product->id }}" type="hidden" name="year" value="{{ $product->year }}">
              <input form="update-{{ $product->id }}" type="hidden" name="description" value="{{ $product->description }}">
            </td>
            <td class="actions">
              <form id="update-{{ $product->id }}" method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
              </form>
              <button class="btn-outline" type="submit" form="update-{{ $product->id }}">Update</button>
              <form method="POST" action="{{ route('products.destroy', $product) }}">
                @csrf
                @method('DELETE')
                <button class="btn-outline" type="submit" onclick="return confirm('Hapus produk ini?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" style="text-align:center; color:var(--muted);">Belum ada produk.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card">
    <h2 style="margin:0 0 1rem;">Riwayat Pembelian</h2>
    @if(isset($orders) && $orders->count())
      <table>
        <thead>
          <tr>
            <th>Pembeli</th>
            <th>Produk</th>
            <th>Status</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          @foreach($orders as $order)
            <tr>
              <td>{{ $order->user?->name ?? 'Tidak diketahui' }}</td>
              <td>{{ $order->product?->name ?? 'Produk dihapus' }}</td>
              <td>{{ $order->status ?? '-' }}</td>
              <td>{{ optional($order->created_at)->format('d M Y H:i') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p style="color:var(--muted); margin:0;">Belum ada riwayat pembelian.</p>
    @endif
  </div>

  <div id="toast" class="toast" aria-live="assertive"></div>
  <script>
    (function() {
      const toastEl = document.getElementById('toast');
      const message = @json(session('status') ?? ($errors->any() ? $errors->first() : null));
      const isError = {{ $errors->any() ? 'true' : 'false' }};
      if (message) {
        toastEl.textContent = message;
        toastEl.classList.add('show', isError ? 'error' : 'success');
        setTimeout(() => toastEl.classList.remove('show'), 3000);
      }
    })();
  </script>
</body>
</html>
