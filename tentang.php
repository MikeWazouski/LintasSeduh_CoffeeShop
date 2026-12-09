<?php
  date_default_timezone_set('Asia/Jakarta');
  $currentPage = 'tentang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami — Lintas Seduh Roastery</title>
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

    /* Kontainer Tentang Kami Lega */
    .about-stage {
      width: 100%;
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px 40px 56px;
      display: grid;
      grid-template-columns: 1.35fr 0.95fr;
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

    .hero-heading { font-family: 'Newsreader', serif; font-size: 42px; font-weight: 500; line-height: 1.1; margin-bottom: 18px; }
    .history-prose p { font-size: 15px; line-height: 1.8; color: var(--ink-main); margin-bottom: 16px; }
    .timeline-box { margin-top: 26px; border-top: 1px solid var(--border-ink); padding-top: 18px; }
    .timeline-row { display: grid; grid-template-columns: 88px 1fr; gap: 14px; padding: 12px 0; border-bottom: 1px dashed var(--border-subtle); font-size: 13.5px; }
    .timeline-year { font-family: 'JetBrains Mono', monospace; font-weight: 700; color: var(--accent-rust); }

    .dossier-card { border: 1.5px solid var(--border-ink); padding: 28px; background: rgba(255, 255, 255, 0.28); display: flex; flex-direction: column; justify-content: space-between; gap: 22px; position: relative; }
    .dossier-block { padding-bottom: 18px; border-bottom: 1px dashed var(--border-subtle); }
    .dossier-block:last-of-type { border-bottom: none; padding-bottom: 0; }
    .dossier-label { font-family: 'JetBrains Mono', monospace; font-size: 10.5px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
    .hours-row { display: flex; justify-content: space-between; font-family: 'JetBrains Mono', monospace; font-size: 12.5px; padding: 5px 0; }
    .contact-line { font-family: 'JetBrains Mono', monospace; font-size: 12.5px; line-height: 1.75; }

    .archive-seal {
      align-self: flex-end; width: 112px; height: 112px; border-radius: 50%;
      border: 1.5px solid var(--accent-sage); color: var(--accent-sage);
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      text-align: center; transform: rotate(-10deg); font-family: 'JetBrains Mono', monospace; position: relative;
    }
    .archive-seal::after { content: ""; position: absolute; inset: 4px; border-radius: 50%; border: 1px dashed var(--accent-sage); }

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
      .about-stage { grid-template-columns: 1fr; }
      .header-meta { display: none; }
    }
    @media (max-width: 640px) {
      .header-inner, .about-stage, .site-footer { padding-left: 20px; padding-right: 20px; }
    }
  </style>
</head>
<body>
  <div>
    <!-- HEADER BIASA FULL-WIDTH -->
    <?php include 'header.php'; ?>

    <main class="about-stage">
      <section>
        <div class="section-kicker">
          <span>DOKUMEN RIWAYAT • KODE 8842</span>
        </div>
        <h2 class="hero-heading">Jejak Perjalanan Seduh</h2>

        <div class="history-prose">
          <p>
            <strong>Lintas Seduh</strong> bermula pada tahun 2019 dari sebuah ruang sangrai kecil di dekat jalur perlintasan kereta lama di dataran tinggi Priangan. Gagasan awalnya sederhana: memperlakukan setiap biji kopi layaknya dokumen perjalanan—mencatat asal kebun, ketinggian tanam, proses pascapanen, hingga profil sangrai sebelum tiba di cangkir pelanggan.
          </p>
          <p>
            Kami bekerja langsung bersama petani mikro di lereng Gunung Tilu, Manglayang, dan Galunggung untuk memastikan transparansi panen serta konsistensi karakter rasa musiman. Setiap pesanan dicatat melalui sistem manifes antrean agar penyeduhan dilakukan satu per satu secara presisi tanpa tergesa.
          </p>
        </div>

        <div class="timeline-box">
          <div class="dossier-label">LINI MASA PERJALANAN</div>
          <div class="timeline-row">
            <span class="timeline-year">2019</span>
            <span>Mesin sangrai kapasitas 1 kg pertama beroperasi di garasi stasiun lama dengan 4 meja kayu.</span>
          </div>
          <div class="timeline-row">
            <span class="timeline-year">2022</span>
            <span>Membuka kemitraan langsung pascapanen dengan kelompok tani kopi Priangan Timur.</span>
          </div>
          <div class="timeline-row">
            <span class="timeline-year">2026</span>
            <span>Meluncurkan sistem Paspor Antrean Digital untuk merapikan alur seduh harian.</span>
          </div>
        </div>
      </section>

      <aside class="dossier-card">
        <div>
          <div class="dossier-block">
            <div class="dossier-label">JAM OPERASIONAL STASIUN</div>
            <div class="hours-row">
              <span>Senin – Jumat</span>
              <strong>07:30 – 22:00 WIB</strong>
            </div>
            <div class="hours-row">
              <span>Sabtu – Minggu</span>
              <strong>07:00 – 23:00 WIB</strong>
            </div>
            <div class="hours-row" style="color:var(--accent-rust); margin-top:4px;">
              <span>Last Order Bar</span>
              <span>30 Menit Sebelum Tutup</span>
            </div>
          </div>

          <div class="dossier-block" style="margin-top:18px;">
            <div class="dossier-label">ALAMAT & KOORDINAT</div>
            <p class="contact-line">
              Jl. Jalur Lintas Stasiun No. 14,<br />
              Kel. Cempaka, Kec. Cihideung,<br />
              Tasikmalaya, Jawa Barat 46126
            </p>
            <p class="mono" style="font-size:10.5px; color:var(--ink-muted); margin-top:6px;">
              KOORDINAT: 7°19'38.4"S 108°13'14.2"E
            </p>
          </div>

          <div class="dossier-block" style="margin-top:18px;">
            <div class="dossier-label">KONTAK & RESERVASI ROASTERY</div>
            <p class="contact-line">
              WhatsApp Bar : +62 812-8842-2019<br />
              Pos-el Biji  : arsip@lintasseduh.id<br />
              Instagram    : @lintasseduh.roastery
            </p>
          </div>
        </div>

        <div class="archive-seal">
          <span style="font-size:9px; letter-spacing:0.14em;">TERDAFTAR</span>
          <strong style="font-size:11px; margin:2px 0;">LINTAS SEDUH</strong>
          <span style="font-size:8px;">SEJAK 2019</span>
        </div>
      </aside>
    </main>
  </div>

  <footer class="site-footer">
    <div class="footer-inner">
      <span>LINTAS SEDUH ROASTERY • JALUR PRIANGAN 8842</span>
      <span>ARSIP RESMI • PRIANGAN, JAWA BARAT</span>
    </div>
  </footer>
</body>
</html>