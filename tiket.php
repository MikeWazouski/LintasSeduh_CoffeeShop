<?php
date_default_timezone_set('Asia/Jakarta');
$currentPage = 'tiket';
$queueNo = htmlspecialchars($_GET['no'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tiket Antrean — Lintas Seduh</title>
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

    .header-left { justify-self: start; }
    .brand-link { text-decoration: none; color: var(--ink-main); display: inline-block; }
    .brand-title { font-family: 'Newsreader', serif; font-size: 30px; font-weight: 500; line-height: 1; }

    .top-nav { justify-self: center; display: flex; align-items: center; gap: 8px; }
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
    .nav-link:hover { color: var(--ink-main); border-color: var(--border-subtle); }
    .nav-link.active { color: var(--bg-paper); background: var(--ink-main); border-color: var(--ink-main); font-weight: 600; }

    .header-right { justify-self: end; }
    .header-meta {
      text-align: right;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      line-height: 1.45;
      color: var(--ink-muted);
      letter-spacing: 0.08em;
    }

    .double-rule-strip { border-top: 1px solid var(--border-ink); height: 3px; background: var(--bg-paper); }

    /* Kontainer Tiket */
    .ticket-stage {
      width: 100%;
      max-width: 960px;
      margin: 0 auto;
      padding: 36px 40px 56px;
    }

    .status-strip { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .status-pill { display: inline-flex; align-items: center; gap: 8px; font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-muted); }
    .dot-indicator { width: 9px; height: 9px; border-radius: 50%; background: var(--accent-rust); box-shadow: 0 0 0 3px rgba(184, 74, 39, 0.2); }
    .dot-indicator.verified { background: var(--accent-sage); box-shadow: 0 0 0 3px rgba(46, 90, 68, 0.2); }

    .boarding-card { border: 1.5px solid var(--border-ink); padding: 30px 32px; position: relative; background: rgba(255, 255, 255, 0.28); overflow: hidden; }
    .watermark-seal {
      position: absolute; left: 50%; bottom: 24px; transform: translateX(-50%) rotate(-8deg);
      width: 148px; height: 148px; border-radius: 50%; border: 1.5px solid rgba(30, 34, 29, 0.11);
      display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;
      pointer-events: none; color: rgba(30, 34, 29, 0.14);
    }
    .watermark-seal::after { content: ""; position: absolute; inset: 5px; border-radius: 50%; border: 1px dashed rgba(30, 34, 29, 0.11); }

    .card-top-row { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 18px; border-bottom: 1px solid var(--border-subtle); gap: 16px; }
    .validation-label { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; color: var(--ink-muted); }
    .queue-big { font-family: 'JetBrains Mono', monospace; font-size: 28px; font-weight: 700; letter-spacing: 0.04em; margin-top: 4px; }

    /* STEMPEL RESMI */
    .ink-stamp {
      display: inline-flex; flex-direction: column; align-items: center; justify-content: center;
      padding: 8px 16px; border: 2.5px solid currentColor; border-radius: 3px;
      font-family: 'JetBrains Mono', monospace; text-transform: uppercase; letter-spacing: 0.14em;
      position: relative; user-select: none; transform: rotate(-3.5deg);
      box-shadow: inset 0 0 0 1px rgba(243, 239, 230, 0.6);
      mask-image: radial-gradient(circle at 20% 30%, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.82) 60%, rgba(0,0,0,0.96) 100%);
      -webkit-mask-image: radial-gradient(circle at 20% 30%, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.82) 60%, rgba(0,0,0,0.96) 100%);
      transition: all 0.25s ease;
    }
    .ink-stamp::before { content: ""; position: absolute; inset: 3px; border: 1px solid currentColor; pointer-events: none; }
    .ink-stamp-main { font-size: 12px; font-weight: 700; line-height: 1.2; }
    .ink-stamp-sub { font-size: 9px; font-weight: 500; letter-spacing: 0.16em; margin-top: 3px; opacity: 0.9; }
    .stamp-pending { color: var(--accent-rust); background-color: rgba(184, 74, 39, 0.04); }
    .stamp-verified { color: var(--accent-sage); background-color: rgba(46, 90, 68, 0.06); transform: rotate(-4deg) scale(1.02); animation: stampSlam 0.28s cubic-bezier(0.22, 1, 0.36, 1); }

    @keyframes stampSlam {
      0% { transform: scale(1.45) rotate(-8deg); opacity: 0.2; }
      70% { transform: scale(0.96) rotate(-3deg); opacity: 1; }
      100% { transform: scale(1.02) rotate(-4deg); opacity: 1; }
    }

    .passenger-block { padding: 22px 0; border-bottom: 1px dashed var(--border-subtle); display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; }
    .field-caption { font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 6px; }
    .passenger-name { font-family: 'Newsreader', serif; font-size: 40px; font-weight: 500; line-height: 1.05; }
    .passenger-sub { font-family: 'JetBrains Mono', monospace; font-size: 13px; color: var(--ink-main); margin-top: 8px; }
    .barista-credit { font-family: 'JetBrains Mono', monospace; font-size: 11.5px; color: var(--accent-sage); margin-top: 6px; }

    .manifest-section { padding: 22px 0; position: relative; z-index: 1; }
    .manifest-row { display: flex; justify-content: space-between; align-items: center; font-family: 'JetBrains Mono', monospace; font-size: 14px; padding: 7px 0; }
    .note-callout { margin-top: 12px; padding: 10px 12px; border-left: 2.5px solid var(--accent-rust); background: rgba(184, 74, 39, 0.05); font-family: 'JetBrains Mono', monospace; font-size: 12px; }
    .manifest-total { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border-subtle); display: flex; justify-content: space-between; align-items: baseline; }

    .barcode-strip { margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--border-subtle); }
    .barcode-bars {
      height: 28px; width: 100%;
      background: repeating-linear-gradient(to right, var(--ink-main) 0px, var(--ink-main) 2px, transparent 2px, transparent 5px, var(--ink-main) 5px, var(--ink-main) 6px, transparent 6px, transparent 10px, var(--ink-main) 10px, var(--ink-main) 13px, transparent 13px, transparent 16px);
      opacity: 0.85;
    }
    .barcode-meta { display: flex; justify-content: space-between; font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 0.14em; color: var(--ink-muted); margin-top: 6px; }

    .empty-state { border: 1.5px dashed var(--border-ink); padding: 56px 24px; text-align: center; background: rgba(255, 255, 255, 0.22); }
    .action-bar { margin-top: 22px; display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; }
    .btn-secondary {
      padding: 13px 18px; border: 1.5px solid var(--border-ink); background: transparent; color: var(--ink-main);
      font-family: 'JetBrains Mono', monospace; font-size: 12px; letter-spacing: 0.1em; text-transform: uppercase;
      text-decoration: none; cursor: pointer; display: inline-flex; align-items: center;
    }
    .btn-secondary:hover { background: var(--ink-main); color: var(--bg-paper); }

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
      .header-inner { grid-template-columns: 1fr; justify-items: center; gap: 12px; }
      .header-left { justify-self: center; }
      .header-right { display: none; }
    }
    @media (max-width: 640px) {
      .header-inner, .ticket-stage, .site-footer { padding-left: 20px; padding-right: 20px; }
      .card-top-row { flex-direction: column; }
    }
  </style>
</head>
<body>
  <div>
    <?php include 'header.php'; ?>

    <main class="ticket-stage" id="ticketMainContainer">
      <p class="mono" style="font-size:12px; color:var(--ink-muted);">Memuat data tiket antrean...</p>
    </main>
  </div>

  <footer class="site-footer">
    <div class="footer-inner">
      <span>LINTAS SEDUH ROASTERY • JALUR PRIANGAN 8842</span>
      <span>TUNJUKKAN TIKET SAAT NOMOR ANTREAN DIPANGGIL</span>
    </div>
  </footer>

  <script>
    const URL_NO = <?= json_encode($queueNo) ?>;
    let lastSignature = null;

    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = str ?? '';
      return div.innerHTML;
    }

    async function fetchAndRenderTicket() {
      const container = document.getElementById('ticketMainContainer');
      const ticketNo = URL_NO || localStorage.getItem('lintas_seduh_last_ticket');

      if (!ticketNo) {
        container.innerHTML = `
          <div class="empty-state">
            <p class="mono" style="font-size:11px; letter-spacing:0.14em; color:var(--ink-muted);">BELUM ADA TIKET AKTIF</p>
            <h2 class="serif" style="font-size:32px; margin:8px 0 12px;">Belum Ada Manifes Pesanan</h2>
            <p style="font-size:14.5px; color:var(--ink-muted); margin-bottom:22px;">Silakan pilih kopi atau kudapan terlebih dahulu untuk menerbitkan paspor antrean Anda.</p>
            <a href="index.php" class="btn-secondary">BUAT PESANAN BARU →</a>
          </div>
        `;
        return;
      }

      try {
        const res = await fetch(`api_orders.php?action=detail&no=${encodeURIComponent(ticketNo)}`, {
          cache: 'no-store'
        });
        const data = await res.json();

        if (!data.success || !data.order) {
          localStorage.removeItem('lintas_seduh_last_ticket');
          container.innerHTML = `
            <div class="empty-state">
              <p class="mono" style="font-size:12px; color:var(--accent-rust);">TIKET ${escapeHtml(ticketNo)} TIDAK DITEMUKAN ATAU SUDAH SELESAI</p>
              <a href="index.php" class="btn-secondary" style="margin-top:16px;">KEMBALI KE MENU →</a>
            </div>
          `;
          return;
        }

        const ticket = data.order;
        const signature = `${ticket.queue_number}|${ticket.status}|${ticket.barista_name || ''}`;
        if (lastSignature === signature) return;
        lastSignature = signature;

        const isVerified = ticket.status === 'verified';
        const dt = new Date(ticket.created_at.replace(' ', 'T'));
        const timeStr = isNaN(dt) ? ticket.created_at : dt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const dateStr = isNaN(dt) ? '' : dt.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).toUpperCase();

        // Aman meskipun elemen headerDateMeta sedang tidak ada
        const headerDateEl = document.getElementById('headerDateMeta');
        if (headerDateEl && dateStr) {
          headerDateEl.textContent = dateStr;
        }

        const baristaName = ticket.barista_name ? escapeHtml(ticket.barista_name) : 'Menunggu Penugasan Barista';
        const baristaInfoHtml = isVerified && ticket.barista_name
          ? `<div class="barista-credit">BARISTA BERTUGAS: <strong>${baristaName}</strong></div>`
          : `<div class="mono" style="font-size:11px; color:var(--ink-muted); margin-top:6px;">BARISTA BERTUGAS: ${baristaName}</div>`;

        const items = Array.isArray(ticket.items) ? ticket.items : [];
        const itemsHtml = items.map(item => `
          <div class="manifest-row">
            <span>${item.qty}x ${escapeHtml(item.name)}</span>
            <span>${formatRupiah(item.price * item.qty)}</span>
          </div>
        `).join('');

        const noteHtml = (ticket.customer_note && ticket.customer_note.trim() !== '')
          ? `<div class="note-callout"><strong>CATATAN:</strong> ${escapeHtml(ticket.customer_note)}</div>`
          : '';

        container.innerHTML = `
          <div class="status-strip">
            <div class="status-pill">
              <span class="dot-indicator ${isVerified ? 'verified' : ''}"></span>
              <span>${isVerified ? 'PESANAN TELAH DISERAHKAN' : 'DALAM ANTREAN SEDUH'}</span>
            </div>
            <span class="mono" style="font-size:11px; color:var(--ink-muted);">TERBIT ${timeStr} WIB</span>
          </div>

          <section class="boarding-card">
            <div class="watermark-seal">
              <span class="serif" style="font-style:italic; font-size:16px;">Lintas Seduh</span>
              <span class="mono" style="font-size:9px; letter-spacing:0.16em; margin-top:4px;">ROASTERY • 8842</span>
            </div>

            <div class="card-top-row">
              <div>
                <div class="validation-label">BUKTI VALIDASI BARISTA</div>
                <div class="queue-big">NO. ${escapeHtml(ticket.queue_number)}</div>
              </div>

              <div class="ink-stamp ${isVerified ? 'stamp-verified' : 'stamp-pending'}" role="status">
                <span class="ink-stamp-main">${isVerified ? 'TERVERIFIKASI & DISERAHKAN' : 'MENUNGGU PENGESAHAN'}</span>
                <span class="ink-stamp-sub">${isVerified ? 'OLEH ' + baristaName.toUpperCase() : 'BARISTA CHECK • 8842'}</span>
              </div>
            </div>

            <div class="passenger-block">
              <div>
                <div class="field-caption">ATAS NAMA PENUMPANG / TAMU</div>
                <h2 class="passenger-name">${escapeHtml(ticket.customer_name)}</h2>
                <p class="passenger-sub">${escapeHtml(ticket.service_type)} • ${escapeHtml(ticket.table_info)}</p>
                ${baristaInfoHtml}
              </div>

              <div style="display:flex; align-items:center; gap:12px; font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--ink-muted);">
                <span>BAR SEDUH</span>
                <span style="color:var(--accent-rust);">•---•</span>
                <span>CANGKIR ANDA</span>
              </div>
            </div>

            <div class="manifest-section">
              <div class="field-caption">RINGKASAN MANIFES</div>
              ${itemsHtml}
              ${noteHtml}
              <div class="manifest-total">
                <span class="mono" style="font-size:11px; color:var(--ink-muted);">TOTAL PEMBAYARAN</span>
                <span class="mono" style="font-size:18px; font-weight:700;">${formatRupiah(ticket.total_price)}</span>
              </div>
            </div>

            <div class="barcode-strip">
              <div class="barcode-bars"></div>
              <div class="barcode-meta">
                <span>LINTAS SEDUH • VALID PASS</span>
                <span>TICKET / ${escapeHtml(ticket.queue_number)}</span>
              </div>
            </div>
          </section>

          <div class="action-bar">
            <a href="index.php" class="btn-secondary">← PESAN LAGI</a>
            <span class="mono" style="font-size:11px; color:var(--ink-muted);">Memeriksa pembaruan stempel barista otomatis...</span>
          </div>
        `;
      } catch (err) {
        container.innerHTML = `
          <div class="empty-state">
            <p class="mono" style="font-size:12px; color:var(--accent-rust);">GAGAL MEMUAT DATA DARI SERVER</p>
            <p class="mono" style="font-size:11px; color:var(--ink-muted); margin-top:8px;">Pastikan Apache & MariaDB aktif serta file api_orders.php tersedia.</p>
          </div>
        `;
        console.error(err);
      }
    }

    fetchAndRenderTicket();
    setInterval(fetchAndRenderTicket, 3000);
  </script>
</body>
</html>