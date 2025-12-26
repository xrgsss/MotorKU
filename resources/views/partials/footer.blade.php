<style>
  :root {
    --footer-bg: #0f172a;
    --footer-card: #111827;
    --footer-text: #e2e8f0;
    --footer-muted: #9ca3af;
    --footer-accent: linear-gradient(135deg, #a855f7, #38bdf8);
    --footer-border: rgba(255,255,255,0.08);
  }
  .site-footer {
    background: var(--footer-bg);
    color: var(--footer-text);
    margin-top: 2rem;
    padding: 2.5rem 1.5rem 2rem;
    font-family: 'Poppins', 'Segoe UI', Tahoma, sans-serif;
  }
  .site-footer .footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1.2rem 2rem;
    align-items: start;
    max-width: 1200px;
    margin: 0 auto;
  }
  .site-footer .brand h3 {
    margin: 0 0 0.4rem;
    font-size: 1.15rem;
  }
  .site-footer ul {
    list-style: none;
    padding: 0;
    margin: 0.4rem 0 0;
  }
  .site-footer li {
    margin: 0.25rem 0;
    color: var(--footer-muted);
  }
  .site-footer h4 {
    margin: 0;
    font-size: 1rem;
    color: var(--footer-text);
  }
  .site-footer .bottom-bar {
    max-width: 1200px;
    margin: 1.8rem auto 0;
    padding-top: 1rem;
    border-top: 1px solid var(--footer-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    color: var(--footer-muted);
  }
  .site-footer .social {
    display: flex;
    gap: 0.5rem;
  }
  .site-footer .social span {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--footer-accent);
    color: #0b1225;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    font-weight: 700;
    box-shadow: 0 8px 16px rgba(0,0,0,0.25);
  }
</style>
<footer class="site-footer">
  <div class="footer-grid">
    <div class="brand">
      <h3>Perselastore</h3>
      <ul>
        <li>6282126601967</li>
        <li>Ruko Lamongan Trade Center A-31</li>
        <li>perselastore@gmail.com</li>
      </ul>
    </div>
    <div>
      <h4>Tentang</h4>
      <ul>
        <li>Beranda</li>
        <li>Tentang</li>
        <li>Produk</li>
        <li>Kontak</li>
      </ul>
    </div>
    <div>
      <h4>Kategori Produk</h4>
      <ul>
        <li>Etams Collection</li>
        <li>Fashion</li>
        <li>Accessories</li>
        <li>Kids</li>
      </ul>
    </div>
    <div>
      <h4>Layanan</h4>
      <ul>
        <li>Artikel</li>
        <li>Syarat & Ketentuan</li>
        <li>FAQ</li>
      </ul>
    </div>
  </div>
  <div class="bottom-bar">
    <span>© Copyright 2020 - 2025</span>
    <div class="social">
      <span>F</span>
      <span>T</span>
      <span>I</span>
    </div>
  </div>
</footer>
