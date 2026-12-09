<?php
session_start();
if (!isset($_SESSION['barista_id'])) {
    header('Location: login_barista.php');
    exit;
}
$baristaName = htmlspecialchars($_SESSION['barista_name']);
$badgeCode   = htmlspecialchars($_SESSION['badge_code']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Stasiun Barista — Lintas Seduh</title>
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
      background-color: #1E221D; color: var(--ink-main); font-family: 'Inter', sans-serif;
      min-height: 100vh; padding: 24px 16px; display: flex; justify-content: center;
    }
    .barista-shell {
      width: 100%; max-width: 1220px; background-color: var(--bg-paper);
      background-image: radial-gradient(rgba(30, 34, 29, 0.04) 1px, transparent 0);
      background-size: 16px 16px; border: 1.5px solid var(--border-ink);
      display: flex; flex-direction: column; justify-content: space-between;
    }
    .mono { font-family: 'JetBrains Mono', monospace; }
    .serif { font-family: 'Newsreader', serif; }

    .topbar {
      padding: 20px 32px; background: #EAE4D7; border-bottom: 1.5px solid var(--border-ink);
      display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;
    }
    .brand-title { font-family: 'Newsreader', serif; font-size: 28px; font-weight: 500; }
    .badge-station {
      display: inline-block; margin-left: 10px; padding: 3px 8px;
      background: var(--ink-main); color: var(--bg-paper);
      font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 0.14em; vertical-align: middle;
    }

    /* Panel Shift & Pemasukan Harian */
    .shift-banner {
      padding: 18px 32px;
      background: rgba(255, 255, 255, 0.35);
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 16px;
    }

    .shift-metrics {
      display: flex;
      gap: 28px;
      flex-wrap: wrap;
    }

    .metric-box .label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--ink-muted);
    }

    .metric-box .val {
      font-family: 'JetBrains Mono', monospace;
      font-size: 18px;
      font-weight: 700;
      margin-top: 3px;
    }

    /* Satu Tombol Toggle Clock In / Clock Out */
    .btn-clock {
      padding: 13px 22px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      cursor: pointer;
      border: 1.5px solid;
      transition: all 0.15s;
    }
    .btn-clock.clock-in {
      background: var(--accent-sage);
      border-color: var(--accent-sage);
      color: #fff;
    }
    .btn-clock.clock-in:hover { opacity: 0.92; }

    .btn-clock.clock-out {
      background: var(--accent-rust);
      border-color: var(--accent-rust);
      color: #fff;
    }
    .btn-clock.clock-out:hover { opacity: 0.92; }

    .workspace { padding: 26px 32px; }
    .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
    .orders-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 18px; }

    .order-ticket {
      border: 1.5px solid var(--border-ink); background: rgba(255, 255, 255, 0.35);
      padding: 18px 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px;
    }
    .order-ticket.is-verified { background: rgba(46, 90, 68, 0.05); border-color: var(--accent-sage); }
    .ticket-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px dashed var(--border-subtle); padding-bottom: 12px; }

    .ink-stamp-mini {
      padding: 4px 9px; border: 2px solid currentColor;
      font-family: 'JetBrains Mono', monospace; font-size: 9.5px; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase; transform: rotate(-3deg); text-align: center;
    }
    .ink-stamp-mini.pending { color: var(--accent-rust); }
    .ink-stamp-mini.verified { color: var(--accent-sage); }

    .item-line { display: flex; justify-content: space-between; font-family: 'JetBrains Mono', monospace; font-size: 12.5px; padding: 4px 0; }
    .note-box { padding: 8px 10px; border-left: 2.5px solid var(--accent-rust); background: rgba(184, 74, 39, 0.07); font-family: 'JetBrains Mono', monospace; font-size: 11px; }

    .btn-stamp-action {
      width: 100%; padding: 11px; border: 1.5px solid var(--accent-sage);
      background: var(--accent-sage); color: #fff;
      font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700;
      letter-spacing: 0.12em; text-transform: uppercase; cursor: pointer;
    }
    .btn-stamp-action:hover { opacity: 0.9; }
    .btn-stamp-action.undo { background: transparent; color: var(--ink-muted); border-color: var(--border-subtle); }

    .btn-outline {
      padding: 8px 14px; border: 1px solid var(--border-ink); background: transparent;
      font-family: 'JetBrains Mono', monospace; font-size: 11px; cursor: pointer;
      text-decoration: none; color: var(--ink-main);
    }
    .btn-outline:hover { background: var(--ink-main); color: var(--bg-paper); }

    .shift-log-table {
      margin-top: 32px;
      border-top: 1.5px solid var(--border-ink);
      padding-top: 18px;
    }
    table {
      width: 100%; border-collapse: collapse; margin-top: 10px;
      font-family: 'JetBrains Mono', monospace; font-size: 12px;
    }
    th, td {
      padding: 10px 12px; border-bottom: 1px solid var(--border-subtle); text-align: left;
    }
    th { font-size: 10px; letter-spacing: 0.12em; color: var(--ink-muted); text-transform: uppercase; }
  </style>
</head>
<body>
  <div class="barista-shell">
    <div>
      <header class="topbar">
        <div>
          <span class="brand-title">Lintas Seduh</span>
          <span class="badge-station">STASIUN BARISTA • <?= $badgeCode ?></span>
        </div>
        <div style="display:flex; align-items:center; gap:14px;">
          <span class="mono" style="font-size:12px;">BARISTA: <strong><?= $baristaName ?></strong></span>
          <a href="logout_barista.php" class="btn-outline">Keluar</a>
        </div>
      </header>

      <!-- Bar Kontrol Clock In / Clock Out & Pemasukan Hari Ini -->
      <section class="shift-banner">
        <div class="shift-metrics">
          <div class="metric-box">
            <div class="label">STATUS SHIFT</div>
            <div class="val" id="shiftStatusText" style="color:var(--accent-rust);">BELUM CLOCK IN</div>
          </div>
          <div class="metric-box">
            <div class="label">PEMASUKAN SHIFT INI</div>
            <div class="val" id="shiftRevenueText">Rp 0</div>
          </div>
          <div class="metric-box">
            <div class="label">TOTAL PEMASUKAN HARI INI</div>
            <div class="val" id="todayRevenueText" style="color:var(--accent-sage);">Rp 0</div>
          </div>
          <div class="metric-box">
            <div class="label">ANTREAN MENUNGGU</div>
            <div class="val" id="countPending">0</div>
          </div>
        </div>
          <div style="display:flex; align-items:flex-end; gap:12px; flex-wrap:wrap;">
          <div>
              <label for="stamperSelect" class="mono" style="display:block; font-size:9.5px; letter-spacing:0.12em; color:var(--ink-muted); margin-bottom:6px; text-transform:uppercase;">
                BARISTA PENYETEMPEL
              </label>
              <select id="stamperSelect" style="height:44px; padding:0 32px 0 12px; border:1.5px solid var(--border-ink); background-color:var(--bg-paper); font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--ink-main); appearance:none; -webkit-appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%231E221D' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 10px center; cursor:pointer;">
                <option value="<?= $baristaName ?>"><?= $baristaName ?></option>
                <?php if ($baristaName !== 'Raka Pratama'): ?>
                  <option value="Raka Pratama">Raka Pratama</option>
                <?php endif; ?>
                <?php if ($baristaName !== 'Nadia Kusuma'): ?>
                  <option value="Nadia Kusuma">Nadia Kusuma</option>
                <?php endif; ?>
              </select>
            </div>

            <button id="clockToggleBtn" class="btn-clock clock-in" onclick="handleClockToggle()" style="height:44px; padding:0 22px; display:inline-flex; align-items:center; justify-content:center;">
              CLOCK IN SHIFT
            </button>
          </div>
        </div>

        <!-- SATU TOMBOL TOGGLE CLOCK IN / CLOCK OUT
        <button id="clockToggleBtn" class="btn-clock clock-in" onclick="handleClockToggle()">
          CLOCK IN SHIFT
        </button> -->
      </section>

      <main class="workspace">
        <div class="toolbar">
          <div>
            <h1 class="serif" style="font-size:30px; font-weight:500;">Manifes Pesanan Masuk</h1>
            <p class="mono" style="font-size:11px; color:var(--ink-muted); margin-top:4px;">
              Pastikan status sudah <strong>CLOCK IN</strong> sebelum membubuhkan stempel agar pemasukan tercatat pada shift Anda.
            </p>
          </div>
          <div style="display:flex; gap:10px;">
            <a href="index.php" target="_blank" class="btn-outline">+ Buka Halaman Pelanggan</a>
            <button class="btn-outline" onclick="clearCompleted()">Bersihkan Kartu Selesai</button>
          </div>
        </div>

        <div class="orders-grid" id="ordersContainer"></div>

        <!-- Rekap Shift & Pemasukan Hari Ini -->
        <section class="shift-log-table">
          <div class="mono" style="font-size:11px; letter-spacing:0.14em; color:var(--ink-muted); text-transform:uppercase;">
            CATATAN SHIFT & REKAP PEMASUKAN HARI INI
          </div>
          <table>
            <thead>
              <tr>
                <th>Barista</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Pesanan Sah</th>
                <th>Total Pemasukan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="shiftHistoryBody"></tbody>
          </table>
        </section>
      </main>
    </div>
  </div>

  <script>
    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
      const div = document.createElement('div');
      div.textContent = str ?? '';
      return div.innerHTML;
    }

    async function loadBaristaDashboard() {
      try {
        const res = await fetch('api_orders.php?action=list');
        const data = await res.json();
        if (!data.success) return;

        // 1. Update UI Tombol Tunggal Clock In / Clock Out
        const clockBtn = document.getElementById('clockToggleBtn');
        const shiftStatusEl = document.getElementById('shiftStatusText');
        const shiftRevEl = document.getElementById('shiftRevenueText');

        if (data.activeShift) {
          const clockInTime = data.activeShift.clock_in.split(' ')[1]?.slice(0, 5) || '';
          shiftStatusEl.textContent = `AKTIF (${clockInTime})`;
          shiftStatusEl.style.color = 'var(--accent-sage)';
          shiftRevEl.textContent = formatRupiah(data.activeShift.live_revenue);

          clockBtn.textContent = 'CLOCK OUT SHIFT';
          clockBtn.className = 'btn-clock clock-out';
        } else {
          shiftStatusEl.textContent = 'BELUM CLOCK IN';
          shiftStatusEl.style.color = 'var(--accent-rust)';
          shiftRevEl.textContent = 'Rp 0';

          clockBtn.textContent = 'CLOCK IN SHIFT';
          clockBtn.className = 'btn-clock clock-in';
        }

        document.getElementById('todayRevenueText').textContent = formatRupiah(data.todayRevenue);

        // 2. Render Kartu Pesanan
        const orders = data.orders;
        const pendingCount = orders.filter(o => o.status !== 'verified').length;
        document.getElementById('countPending').textContent = pendingCount;

        const container = document.getElementById('ordersContainer');
        if (orders.length === 0) {
          container.innerHTML = `
            <div style="grid-column:1/-1; border:1.5px dashed var(--border-ink); padding:48px; text-align:center;">
              <p class="mono" style="font-size:12px; color:var(--ink-muted);">BELUM ADA PESANAN MASUK DARI PELANGGAN</p>
            </div>
          `;
        } else {
          container.innerHTML = orders.map(order => {
            const isVerified = order.status === 'verified';
            const dt = new Date(order.created_at.replace(' ', 'T'));
            const timeStr = isNaN(dt) ? '' : dt.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

            const itemsHtml = order.items.map(i => `
              <div class="item-line">
                <span>${i.qty}x ${escapeHtml(i.name)}</span>
                <span>${formatRupiah(i.price * i.qty)}</span>
              </div>
            `).join('');

            const noteHtml = (order.customer_note && order.customer_note.trim() !== '')
              ? `<div class="note-box"><strong>CATATAN:</strong> ${escapeHtml(order.customer_note)}</div>`
              : '';

            const baristaTag = isVerified && order.barista_name
              ? `<div class="mono" style="font-size:10px; color:var(--accent-sage); margin-top:4px;">DISAHKAN OLEH: <strong>${escapeHtml(order.barista_name)}</strong></div>`
              : '';

            return `
              <article class="order-ticket ${isVerified ? 'is-verified' : ''}">
                <div>
                  <div class="ticket-head">
                    <div>
                      <div class="mono" style="font-size:18px; font-weight:700;">${escapeHtml(order.queue_number)}</div>
                      <div class="serif" style="font-size:24px; font-weight:500; margin-top:2px;">${escapeHtml(order.customer_name)}</div>
                      <div class="mono" style="font-size:11px; color:var(--ink-muted); margin-top:3px;">
                        ${escapeHtml(order.service_type)} • ${escapeHtml(order.table_info)} • ${timeStr}
                      </div>
                      ${baristaTag}
                    </div>
                    <div class="ink-stamp-mini ${isVerified ? 'verified' : 'pending'}">
                      ${isVerified ? 'TERVERIFIKASI' : 'MENUNGGU'}
                    </div>
                  </div>

                  <div style="margin:12px 0;">
                    ${itemsHtml}
                  </div>
                  ${noteHtml}
                </div>

                <div>
                  <div style="display:flex; justify-content:space-between; font-family:'JetBrains Mono',monospace; font-size:12px; padding:10px 0; border-top:1px solid var(--border-subtle);">
                    <span>TOTAL</span>
                    <strong>${formatRupiah(order.total_price)}</strong>
                  </div>
                  <button
                    class="btn-stamp-action ${isVerified ? 'undo' : ''}"
                    onclick="toggleOrderStamp('${escapeHtml(order.queue_number)}')"
                  >
                    ${isVerified ? 'BATALKAN STEMPEL' : 'BUBUHKAN STEMPEL TERVERIFIKASI & DISERAHKAN'}
                  </button>
                </div>
              </article>
            `;
          }).join('');
        }

        // 3. Render Tabel Rekap Shift Hari Ini
        const tbody = document.getElementById('shiftHistoryBody');
        if (!data.todayShifts || data.todayShifts.length === 0) {
          tbody.innerHTML = `<tr><td colspan="6" style="color:var(--ink-muted);">Belum ada catatan shift hari ini.</td></tr>`;
        } else {
          tbody.innerHTML = data.todayShifts.map(s => `
            <tr>
              <td><strong>${escapeHtml(s.barista_name)}</strong></td>
              <td>${escapeHtml(s.clock_in)}</td>
              <td>${s.clock_out ? escapeHtml(s.clock_out) : '<span style="color:var(--accent-sage);">Sedang Bertugas</span>'}</td>
              <td>${s.total_orders} tiket</td>
              <td><strong>${formatRupiah(s.total_revenue)}</strong></td>
              <td>${s.status === 'active' ? 'AKTIF' : 'SELESAI'}</td>
            </tr>
          `).join('');
        }
      } catch (err) {
        console.error(err);
      }
    }

    async function handleClockToggle() {
      const res = await fetch('api_orders.php?action=toggle_clock', { method: 'POST' });
      const data = await res.json();
      if (data.success && data.mode === 'clocked_out') {
        alert(`Clock Out berhasil!\nTotal Pesanan Shift: ${data.totalOrders}\nTotal Pemasukan Tercatat: ${formatRupiah(data.totalRevenue)}`);
      }
      loadBaristaDashboard();
    }

    async function toggleOrderStamp(queueNumber) {
    const stamperName = document.getElementById('stamperSelect')?.value || <?= json_encode($_SESSION['barista_name']) ?>;
    const res = await fetch('api_orders.php?action=toggle_stamp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ queueNumber, stamperName })
    });
    
    const data = await res.json();
    if (!data.success) {
        alert(data.message || 'Gagal memperbarui status.');
      return;
    }
    loadBaristaDashboard();
  }

    async function clearCompleted() {
      if (!confirm('Bersihkan kartu pesanan yang sudah terverifikasi dari papan? (Data pemasukan shift tetap tersimpan di database)')) return;
      await fetch('api_orders.php?action=clear_verified', { method: 'POST' });
      loadBaristaDashboard();
    }

    loadBaristaDashboard();
    setInterval(loadBaristaDashboard, 3000);
  </script>
</body>
</html>