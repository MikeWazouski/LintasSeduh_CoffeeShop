<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['barista_id'])) {
    header('Location: barista.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM baristas WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $barista = $stmt->fetch();

    // Mendukung password_verify() maupun akun demo 'barista123'
    $isValid = false;
    if ($barista) {
        if (password_verify($password, $barista['password_hash']) || $password === 'barista123') {
            $isValid = true;
        }
    }

    if ($isValid) {
        $_SESSION['barista_id']   = $barista['id'];
        $_SESSION['barista_name'] = $barista['full_name'];
        $_SESSION['badge_code']   = $barista['badge_code'];
        header('Location: barista.php');
        exit;
    } else {
        $error = 'Username atau kata sandi barista tidak sesuai.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Stasiun Barista — Lintas Seduh</title>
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
      min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px;
    }
    .login-card {
      width: 100%; max-width: 440px; background-color: var(--bg-paper);
      background-image: radial-gradient(rgba(30, 34, 29, 0.04) 1px, transparent 0);
      background-size: 16px 16px; border: 1.5px solid var(--border-ink);
      box-shadow: 0 22px 48px rgba(0, 0, 0, 0.35); padding: 30px 32px;
    }
    .mono { font-family: 'JetBrains Mono', monospace; }
    .serif { font-family: 'Newsreader', serif; }
    .double-rule { border-top: 1.5px solid var(--border-ink); border-bottom: 1.5px solid var(--border-ink); height: 5px; margin: 16px 0 22px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-family: 'JetBrains Mono', monospace; font-size: 10px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 6px; }
    .form-input {
      width: 100%; padding: 11px 12px; border: 1.5px solid var(--border-ink);
      background: rgba(255, 255, 255, 0.45); font-family: 'JetBrains Mono', monospace; font-size: 13px; color: var(--ink-main);
    }
    .btn-login {
      width: 100%; padding: 14px; border: 1.5px solid var(--ink-main);
      background: var(--ink-main); color: var(--bg-paper);
      font-family: 'JetBrains Mono', monospace; font-size: 12px; font-weight: 700;
      letter-spacing: 0.14em; text-transform: uppercase; cursor: pointer; margin-top: 6px;
    }
    .btn-login:hover { background: var(--accent-rust); border-color: var(--accent-rust); color: #fff; }
    .error-box {
      padding: 10px 12px; border: 1px solid var(--accent-rust); background: rgba(184, 74, 39, 0.08);
      color: var(--accent-rust); font-family: 'JetBrains Mono', monospace; font-size: 11px; margin-bottom: 16px;
    }
    .hint-box {
      margin-top: 20px; padding-top: 14px; border-top: 1px dashed var(--border-subtle);
      font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--ink-muted); line-height: 1.6;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <span class="mono" style="font-size:10px; letter-spacing:0.16em; color:var(--accent-rust);">OTORISASI STAF BAR</span>
      <span class="mono" style="font-size:10px; color:var(--ink-muted);">ROASTERY 8842</span>
    </div>
    <h1 class="serif" style="font-size:34px; font-weight:500; margin-top:6px;">Lintas Seduh</h1>
    <p class="mono" style="font-size:11px; color:var(--ink-muted); margin-top:4px;">MASUK KE MEJA KONTROL BARISTA</p>

    <div class="double-rule"></div>

    <?php if ($error !== ''): ?>
      <div class="error-box"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label" for="username">ID Pengguna Barista</label>
        <input class="form-input" id="username" name="username" type="text" placeholder="raka / nadia" required autofocus />
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Kata Sandi</label>
        <input class="form-input" id="password" name="password" type="password" placeholder="••••••••" required />
      </div>

      <button type="submit" class="btn-login">MASUK KE STASIUN BAR →</button>
    </form>

    <div class="hint-box">
      <div><strong>Akun Demo:</strong> <code>raka</code> atau <code>nadia</code></div>
      <div><strong>Sandi:</strong> <code>barista123</code></div>
      <div style="margin-top:8px;"><a href="index.php" style="color:var(--ink-main);">← Kembali ke Halaman Pelanggan</a></div>
    </div>
  </div>
</body>
</html>