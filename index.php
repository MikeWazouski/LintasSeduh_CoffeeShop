<?php
  date_default_timezone_set('Asia/Jakarta');
  $currentPage = 'index';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lintas Seduh — Paspor & Katalog Kopi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-paper: #F3EFE6;
      --ink-main: #1E221D;
      --ink-muted: #6C6960;
      --accent-rust: #B84A27;
      --accent-sage: #2E5A44;
      --border-ink: #1E221D;
      --border-subtle: rgba(30, 34, 29, 0.22);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: var(--bg-paper);
      background-image: radial-gradient(rgba(30, 34, 29, 0.045) 1px, transparent 0);
      background-size: 16px 16px;
      color: var(--ink-main);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .mono { font-family: 'JetBrains Mono', monospace; }
    .serif { font-family: 'Newsreader', serif; }

    /* Header Konsisten 3-Kolom Grid */
    .site-header {
      background: #EAE4D7;
      border-bottom: 1.5px solid var(--border-ink);
      position: sticky;
      top: 0;
      z-index: 20;
    }

    .header-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 16px 40px;
      display: grid;
      grid-template-columns: 1fr auto 1fr;
      align-items: center;
      gap: 20px;
    }

    .header-left {
      justify-self: start;
    }

    .brand-link {
      text-decoration: none;
      color: var(--ink-main);
      display: inline-block;
    }

    .brand-title {
      font-family: 'Newsreader', serif;
      font-size: 30px;
      font-weight: 500;
      line-height: 1;
    }

    .top-nav {
      justify-self: center;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .nav-link {
      padding: 9px 16px;
      text-decoration: none;
      color: var(--ink-muted);
      border: 1px solid transparent;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      white-space: nowrap;
      transition: color 0.15s, border-color 0.15s, background-color 0.15s;
    }

    .nav-link:hover {
      color: var(--ink-main);
      border-color: var(--border-subtle);
    }

    .nav-link.active {
      color: var(--bg-paper);
      background: var(--ink-main);
      border-color: var(--ink-main);
      font-weight: 600;
    }

    .header-right {
      justify-self: end;
    }

    .header-meta {
      text-align: right;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      line-height: 1.45;
      color: var(--ink-muted);
      letter-spacing: 0.08em;
    }

    .double-rule-strip {
      border-top: 1px solid var(--border-ink);
      height: 3px;
      background: var(--bg-paper);
    }

    @media (max-width: 960px) {
      .header-inner {
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 12px;
      }
      .header-left { justify-self: center; }
      .header-right { display: none; }
    }

    /* Kontainer Utama Lega */
    .main-container {
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 40px 56px;
      display: flex;
      flex-direction: column;
      gap: 40px;
    }

    .section-kicker {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--ink-muted);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 10px;
    }

    .dot-live {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent-sage);
      box-shadow: 0 0 0 3px rgba(46, 90, 68, 0.2);
    }

    .catalog-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      flex-wrap: wrap;
      gap: 18px;
      margin-bottom: 24px;
    }

    .hero-heading { font-family: 'Newsreader', serif; font-size: 42px; font-weight: 500; line-height: 1.08; margin-bottom: 6px; }
    .hero-desc { font-size: 14.5px; color: var(--ink-muted); }

    .filter-bar { display: flex; gap: 8px; flex-wrap: wrap; }
    .filter-btn {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 8px 14px;
      border: 1px solid var(--border-subtle);
      background: transparent;
      color: var(--ink-main);
      cursor: pointer;
      transition: all 0.15s;
    }
    .filter-btn.active, .filter-btn:hover { background: var(--ink-main); color: var(--bg-paper); border-color: var(--ink-main); }

    /* Grid Menu 3 Kolom Lega */
    .menu-list {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    .menu-card {
      border: 1px solid var(--border-ink);
      background: rgba(255, 255, 255, 0.32);
      padding: 18px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }
    .menu-code { font-family: 'JetBrains Mono', monospace; font-size: 10px; color: var(--accent-rust); letter-spacing: 0.1em; }
    .menu-name { font-family: 'Newsreader', serif; font-size: 21px; font-weight: 500; margin: 4px 0 6px; }
    .menu-notes { font-size: 13px; color: var(--ink-muted); line-height: 1.5; }
    .menu-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px dashed var(--border-subtle); }
    .menu-price { font-family: 'JetBrains Mono', monospace; font-size: 13.5px; font-weight: 600; }
    .btn-add {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      padding: 6px 13px;
      border: 1px solid var(--border-ink);
      background: var(--bg-paper);
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }
    .btn-add:hover { background: var(--accent-rust); color: #fff; border-color: var(--accent-rust); }

    .section-divider {
      border: none;
      border-top: 1px dashed var(--border-ink);
    }

    /* Formulir Manifes Pesanan di Bawah Menu */
    .manifest-box {
      border: 1.5px solid var(--border-ink);
      padding: 28px 32px;
      background: rgba(255, 255, 255, 0.28);
    }

    .manifest-grid {
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 32px;
      margin-top: 16px;
    }

    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-family: 'JetBrains Mono', monospace; font-size: 10.5px; letter-spacing: 0.12em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 6px; }
    .form-input, .form-select {
      width: 100%;
      padding: 11px 12px;
      border: 1px solid var(--border-ink);
      background: var(--bg-paper);
      font-family: 'JetBrains Mono', monospace;
      font-size: 12.5px;
      color: var(--ink-main);
    }
    .form-select {
      appearance: none;
      -webkit-appearance: none;
      padding-right: 32px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%231E221D' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 10px center;
      background-size: 12px;
      text-overflow: ellipsis;
      white-space: nowrap;
      overflow: hidden;
      cursor: pointer;
    }
    .form-select:disabled {
      background-color: #E6E0D3;
      border-color: var(--border-subtle);
      color: var(--ink-muted);
      cursor: not-allowed;
      opacity: 0.7;
    }

    .cart-panel {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-left: 1px dashed var(--border-subtle);
      padding-left: 32px;
    }

    .cart-items {
      border-top: 1px solid var(--border-subtle);
      border-bottom: 1px solid var(--border-subtle);
      padding: 10px 0;
      margin: 6px 0 16px;
      min-height: 115px;
      max-height: 230px;
      overflow-y: auto;
    }
    .cart-row { display: flex; justify-content: space-between; align-items: center; font-family: 'JetBrains Mono', monospace; font-size: 12.5px; padding: 6px 0; }
    .qty-controls button { width: 24px; height: 24px; border: 1px solid var(--border-ink); background: transparent; cursor: pointer; font-family: 'JetBrains Mono', monospace; }

    .total-row { display: flex; justify-content: space-between; align-items: baseline; padding-top: 12px; border-top: 1px dashed var(--border-subtle); margin-bottom: 16px; }

    .btn-submit {
      width: 100%;
      padding: 15px;
      border: 1.5px solid var(--accent-rust);
      background: transparent;
      color: var(--accent-rust);
      font-family: 'JetBrains Mono', monospace;
      font-size: 12.5px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      cursor: pointer;
      transition: all 0.15s;
    }
    .btn-submit:hover { background: var(--accent-rust); color: #fff; }

    .site-footer {
      border-top: 1px solid var(--border-subtle);
      background: #EAE4D7;
      padding: 16px 40px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      color: var(--ink-muted);
    }
    .footer-inner {
      max-width: 1280px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    @media (max-width: 960px) {
      .menu-list { grid-template-columns: repeat(2, 1fr); }
      .manifest-grid { grid-template-columns: 1fr; }
      .cart-panel { border-left: none; padding-left: 0; border-top: 1px dashed var(--border-subtle); padding-top: 20px; }
      .header-meta { display: none; }
    }
    @media (max-width: 640px) {
      .menu-list { grid-template-columns: 1fr; }
      .header-inner, .main-container, .site-footer { padding-left: 20px; padding-right: 20px; }
    }
  </style>
</head>
<body>
  <div>
    <!-- HEADER BIASA FULL-WIDTH -->
    <?php include 'header.php'; ?>

    <main class="main-container">
      <!-- BAGIAN 1 (ATAS): KATALOG MENU -->
      <section>
        <div class="section-kicker">
          <span class="dot-live"></span>
          <span>BAR SEDUH AKTIF • PRIORITAS HARIAN</span>
        </div>

        <div class="catalog-header">
          <div>
            <h2 class="hero-heading">Katalog & Rute Rasa</h2>
            <p class="hero-desc">Pilih seduhan dari kebun Priangan menuju cangkir Anda sebelum mencetak tiket antrean.</p>
          </div>

          <div class="filter-bar">
            <button class="filter-btn active" onclick="filterMenu('all', this)">Semua (15)</button>
            <button class="filter-btn" onclick="filterMenu('manual', this)">Manual Brew</button>
            <button class="filter-btn" onclick="filterMenu('espresso', this)">Espresso Bar</button>
            <button class="filter-btn" onclick="filterMenu('nonkopi', this)">Non-Kopi</button>
            <button class="filter-btn" onclick="filterMenu('pastry', this)">Kudapan</button>
          </div>
        </div>

        <div class="menu-list" id="menuContainer"></div>
      </section>

      <hr class="section-divider" />

      <!-- BAGIAN 2 (BAWAH): FORMULIR MANIFES PESANAN -->
      <section class="manifest-box" id="manifestSection">
        <div class="section-kicker" style="justify-content: space-between; border-bottom: 1px solid var(--border-subtle); padding-bottom: 10px;">
          <span>FORMULIR MANIFES PESANAN</span>
          <span>SERI BARU • LINTAS SEDUH</span>
        </div>

        <div class="manifest-grid">
          <div>
            <div class="form-group">
              <label class="form-label" for="customerName">Atas Nama Penumpang / Tamu</label>
              <input class="form-input" id="customerName" type="text" placeholder="Masukkan nama Anda..." />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
              <div class="form-group">
                <label class="form-label" for="serviceType">Rute Layanan</label>
                <select class="form-select" id="serviceType" onchange="handleServiceChange()">
                  <option value="Dine-In">Dine-In (Di Tempat)</option>
                  <option value="Takeaway">Takeaway (Bawa Pulang)</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label" for="tableSelect" id="tableLabel">Pilih Nomor Meja</label>
                <select class="form-select" id="tableSelect">
                  <option value="Meja 01 • Bar Depan">Meja 01 • Bar Depan</option>
                  <option value="Meja 02 • Sudut Baca">Meja 02 • Sudut Baca</option>
                  <option value="Meja 03 • Tengah">Meja 03 • Tengah</option>
                  <option value="Meja 04 • Teras Kiri">Meja 04 • Teras Kiri</option>
                  <option value="Meja 05 • Dekat Jendela">Meja 05 • Dekat Jendela</option>
                  <option value="Meja 06 • Halaman Belakang">Meja 06 • Halaman Belakang</option>
                </select>
              </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
              <label class="form-label" for="customerNote">Catatan Pelanggan (Opsional)</label>
              <input class="form-input" id="customerNote" type="text" placeholder="Contoh: Less sugar, es terpisah, dll..." />
            </div>
          </div>

          <div class="cart-panel">
            <div>
              <div class="form-label">Ringkasan Manifes</div>
              <div class="cart-items" id="cartContainer">
                <p class="mono" style="font-size:11px; color:var(--ink-muted);">Belum ada item dipilih.</p>
              </div>
            </div>

            <div>
              <div class="total-row">
                <span class="mono" style="font-size:11px; color:var(--ink-muted);">TOTAL BIAYA LINTAS</span>
                <span class="serif" id="totalPrice" style="font-size:28px; font-weight:600;">Rp 0</span>
              </div>

              <button class="btn-submit" id="submitBtn" onclick="issueTicket()">
                CETAK TIKET ANTREAN →
              </button>
            </div>
          </div>
        </div>
      </section>
    </main>
  </div>

  <footer class="site-footer">
    <div class="footer-inner">
      <span>LINTAS SEDUH ROASTERY • JALUR PRIANGAN 8842</span>
      <span>BUKA SETIAP HARI 07:00 – 22:00 WIB</span>
    </div>
  </footer>

  <script>
    const MENU_DATA = [
      { id: 'LS-01', cat: 'manual', name: 'V60 Gunung Tilu Natural', notes: 'Fermentasi 72 jam • Nangka matang, gula aren, acidity cerah.', price: 32000 },
      { id: 'LS-02', cat: 'manual', name: 'Japanese Iced Manglayang', notes: 'Diseduh langsung di atas es • Melati, jeruk nipis, bersih.', price: 34000 },
      { id: 'LS-03', cat: 'espresso', name: 'Kopi Susu Lintas Jalur', notes: 'Double ristretto house blend, susu segar, sirup gula kelapa bakar.', price: 26000 },
      { id: 'LS-04', cat: 'espresso', name: 'Flat White Arsip Pagi', notes: 'Microfoam lembut dengan karakter cokelat hitam & kacang panggang.', price: 29000 },
      { id: 'LS-05', cat: 'pastry', name: 'Kue Bolu Kayu Manis & Kenari', notes: 'Panggang pagi • Tekstur padat lembut dengan rempah hangat.', price: 27000 },
      { id: 'LS-06', cat: 'pastry', name: 'Croissant Mentega Asin', notes: 'Lapisan renyah 27 lipatan dengan olesan mentega gurih.', price: 25000 },
      { id: 'LS-07', cat: 'manual', name: 'Kalita Wave Galunggung Honey', notes: 'Body bulat seperti madu hutan • Aprikot kering, teh hitam.', price: 33000 },
      { id: 'LS-08', cat: 'manual', name: 'Cold Brew Stasiun Malam 18 Jam', notes: 'Ekstraksi dingin lambat • Cokelat pekat, rendah asam, segar.', price: 30000 },
      { id: 'LS-09', cat: 'espresso', name: 'Long Black Priangan Roast', notes: 'Double shot espresso di atas air panas • Crema tebal & aromatik.', price: 24000 },
      { id: 'LS-10', cat: 'espresso', name: 'Cappuccino Klasik 1910', notes: 'Perpaduan seimbang espresso, susu hangat, dan busa tebal.', price: 28000 },
      { id: 'LS-11', cat: 'espresso', name: 'Espresso Tonic Jeruk Garut', notes: 'Double espresso, air tonik dingin, perasan kulit jeruk lokal.', price: 31000 },
      { id: 'LS-12', cat: 'nonkopi', name: 'Matcha Uji Susu Dingin', notes: 'Ceremonial grade matcha dikocok manual dengan susu segar.', price: 32000 },
      { id: 'LS-13', cat: 'nonkopi', name: 'Cokelat Panas Kampung Cokelat', notes: '70% dark couverture asli Jawa Barat, lembut dan pekat.', price: 29000 },
      { id: 'LS-14', cat: 'nonkopi', name: 'Teh Rempah Sereh & Jahe Bakar', notes: 'Seduhan herbal hangat untuk perjalanan sore atau hujan.', price: 24000 },
      { id: 'LS-15', cat: 'pastry', name: 'Roti Panggang Kaya & Mentega', notes: 'Roti gandum panggang renyah dengan selai srikaya pandan.', price: 23000 }
    ];

    let cart = [];

    function formatRupiah(num) {
      return 'Rp ' + num.toLocaleString('id-ID');
    }

    function handleServiceChange() {
      const serviceVal = document.getElementById('serviceType').value;
      const tableSelect = document.getElementById('tableSelect');
      const tableLabel = document.getElementById('tableLabel');

      if (serviceVal === 'Takeaway') {
        tableSelect.disabled = true;
        tableLabel.textContent = 'Nomor Meja (Nonaktif)';
      } else {
        tableSelect.disabled = false;
        tableLabel.textContent = 'Pilih Nomor Meja';
      }
    }

    function renderMenu(filter = 'all') {
      const container = document.getElementById('menuContainer');
      const items = filter === 'all' ? MENU_DATA : MENU_DATA.filter(m => m.cat === filter);
      container.innerHTML = items.map(item => `
        <article class="menu-card">
          <div>
            <div class="menu-code">${item.id} • ${item.cat.toUpperCase()}</div>
            <h3 class="menu-name">${item.name}</h3>
            <p class="menu-notes">${item.notes}</p>
          </div>
          <div class="menu-footer">
            <span class="menu-price">${formatRupiah(item.price)}</span>
            <button class="btn-add" onclick="addToCart('${item.id}')">+ Tambah</button>
          </div>
        </article>
      `).join('');
    }

    function filterMenu(cat, btn) {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderMenu(cat);
    }

    function addToCart(id) {
      const product = MENU_DATA.find(m => m.id === id);
      const existing = cart.find(c => c.id === id);
      if (existing) existing.qty += 1;
      else cart.push({ ...product, qty: 1 });
      renderCart();
    }

    function updateQty(id, delta) {
      const idx = cart.findIndex(c => c.id === id);
      if (idx === -1) return;
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) cart.splice(idx, 1);
      renderCart();
    }

    function renderCart() {
      const container = document.getElementById('cartContainer');
      const totalEl = document.getElementById('totalPrice');
      if (cart.length === 0) {
        container.innerHTML = `<p class="mono" style="font-size:11px; color:var(--ink-muted);">Belum ada item dipilih.</p>`;
        totalEl.textContent = 'Rp 0';
        return;
      }
      let total = 0;
      container.innerHTML = cart.map(item => {
        const sub = item.price * item.qty;
        total += sub;
        return `
          <div class="cart-row">
            <div style="max-width:62%;">${item.qty}x ${item.name}</div>
            <div class="qty-controls" style="display:flex; align-items:center; gap:6px;">
              <button onclick="updateQty('${item.id}', -1)">-</button>
              <button onclick="updateQty('${item.id}', 1)">+</button>
              <span style="min-width:82px; text-align:right;">${formatRupiah(sub)}</span>
            </div>
          </div>
        `;
      }).join('');
      totalEl.textContent = formatRupiah(total);
    }

    async function issueTicket() {
      const nameInput = document.getElementById('customerName').value.trim();
      if (!nameInput) {
        alert('Silakan isi nama penumpang / pemesan terlebih dahulu.');
        document.getElementById('customerName').focus();
        return;
      }
      if (cart.length === 0) {
        alert('Pilih minimal 1 menu terlebih dahulu sebelum mencetak tiket.');
        return;
      }

      const btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.textContent = 'MENCETAK MANIFES...';

      const serviceRaw = document.getElementById('serviceType').value;
      const isTakeaway = serviceRaw === 'Takeaway';
      const payload = {
        customerName: nameInput,
        serviceType: isTakeaway ? 'Takeaway (Bawa Pulang)' : 'Dine-In (Di Tempat)',
        tableInfo: isTakeaway ? 'Ambil di Meja Bar' : document.getElementById('tableSelect').value,
        customerNote: document.getElementById('customerNote').value.trim(),
        items: cart,
        total: cart.reduce((acc, i) => acc + i.price * i.qty, 0)
      };

      try {
        const res = await fetch('api_orders.php?action=create', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.success) {
          localStorage.setItem('lintas_seduh_last_ticket', data.queueNumber);
          window.location.href = `tiket.php?no=${encodeURIComponent(data.queueNumber)}`;
        } else {
          alert(data.message || 'Gagal menyimpan pesanan.');
          btn.disabled = false;
          btn.textContent = 'CETAK TIKET ANTREAN →';
        }
      } catch (err) {
        alert('Terjadi kesalahan koneksi ke server PHP.');
        btn.disabled = false;
        btn.textContent = 'CETAK TIKET ANTREAN →';
      }
    }

    renderMenu();
    renderCart();
    handleServiceChange();
  </script>
</body>
</html>