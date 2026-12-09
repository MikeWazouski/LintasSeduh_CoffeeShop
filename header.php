<?php
// $currentPage diisi dari masing-masing halaman: 'index', 'tiket', atau 'tentang'
$currentPage = $currentPage ?? 'index';
$pageNumMap = [
    'index'   => 'HAL. 01 / 03',
    'tiket'   => 'HAL. 02 / 03',
    'tentang' => 'HAL. 03 / 03',
];
$halText = $pageNumMap[$currentPage] ?? 'HAL. 01 / 03';
$tanggalHeader = strtoupper(date('d M Y'));
?>
<header class="site-header">
  <div class="header-inner">
    <div class="header-left">
      <a href="index.php" class="brand-link">
        <h1 class="brand-title">Lintas Seduh</h1>
      </a>
    </div>

    <nav class="top-nav">
      <a href="index.php" class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>">01 Katalog & Pesan</a>
      <a href="tiket.php" class="nav-link <?= $currentPage === 'tiket' ? 'active' : '' ?>">02 Tiket Antrean</a>
      <a href="tentang.php" class="nav-link <?= $currentPage === 'tentang' ? 'active' : '' ?>">03 Tentang Kami</a>
    </nav>

    <div class="header-right">
      <div class="header-meta">
        <div><?= $halText ?></div>
        <div id="headerDateMeta"><?= $tanggalHeader ?></div>
      </div>
    </div>
  </div>
  <div class="double-rule-strip"></div>
</header>