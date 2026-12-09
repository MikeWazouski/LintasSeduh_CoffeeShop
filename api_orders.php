<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Helper hitung pemasukan & jumlah order terverifikasi untuk shift tertentu
function getShiftMetrics(PDO $pdo, int $shiftId): array {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_price), 0) AS total_revenue
        FROM orders
        WHERE shift_id = :sid AND status = 'verified'
    ");
    $stmt->execute([':sid' => $shiftId]);
    $row = $stmt->fetch();
    return [
        'total_orders'  => (int)$row['total_orders'],
        'total_revenue' => (int)$row['total_revenue']
    ];
}

// 1. Pelanggan membuat pesanan baru (Cek apakah ada barista yang Clock In)
if ($method === 'POST' && $action === 'create') {
    // Cek apakah minimal ada 1 barista yang sedang Clock In (status = 'active')
    $stmtCheckGuard = $pdo->query("SELECT COUNT(*) FROM barista_shifts WHERE status = 'active'");
    $activeGuards = (int)$stmtCheckGuard->fetchColumn();

    if ($activeGuards === 0) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Belum ada barista yang berjaga.'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $customerName = trim($input['customerName'] ?? '');
    $serviceType  = trim($input['serviceType'] ?? '');
    $tableInfo    = trim($input['tableInfo'] ?? '');
    $customerNote = trim($input['customerNote'] ?? '');
    $items        = $input['items'] ?? [];
    $totalPrice   = (int)($input['total'] ?? 0);

    if ($customerName === '' || empty($items)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nama dan pesanan wajib diisi.']);
        exit;
    }

    $stmtCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()");
    $todayCount = (int)$stmtCount->fetchColumn();
    $queueNumber = 'LS-' . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);

    $stmt = $pdo->prepare("
        INSERT INTO orders (queue_number, customer_name, service_type, table_info, customer_note, items_json, total_price, status)
        VALUES (:queue_number, :customer_name, :service_type, :table_info, :customer_note, :items_json, :total_price, 'pending')
    ");
    $stmt->execute([
        ':queue_number'  => $queueNumber,
        ':customer_name' => $customerName,
        ':service_type'  => $serviceType,
        ':table_info'    => $tableInfo,
        ':customer_note' => $customerNote,
        ':items_json'    => json_encode($items, JSON_UNESCAPED_UNICODE),
        ':total_price'   => $totalPrice
    ]);

    echo json_encode(['success' => true, 'queueNumber' => $queueNumber]);
    exit;
}

// 2. Detail 1 tiket untuk halaman pelanggan (tiket.php)
if ($method === 'GET' && $action === 'detail') {
    $no = trim($_GET['no'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE queue_number = :no LIMIT 1");
    $stmt->execute([':no' => $no]);
    $row = $stmt->fetch();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Tiket tidak ditemukan.']);
        exit;
    }

    $row['items'] = json_decode($row['items_json'], true);
    unset($row['items_json']);
    echo json_encode(['success' => true, 'order' => $row]);
    exit;
}

// 3. Daftar pesanan & status shift aktif untuk barista.php
if ($method === 'GET' && $action === 'list') {
    $baristaId = $_SESSION['barista_id'] ?? 0;

    // Cek shift aktif barista saat ini (atau shift aktif yang sedang berjalan)
    $stmtShift = $pdo->prepare("SELECT * FROM barista_shifts WHERE barista_id = :bid AND status = 'active' ORDER BY id DESC LIMIT 1");
    $stmtShift->execute([':bid' => $baristaId]);
    $activeShift = $stmtShift->fetch();

    if ($activeShift) {
        $metrics = getShiftMetrics($pdo, (int)$activeShift['id']);
        $activeShift['live_orders']  = $metrics['total_orders'];
        $activeShift['live_revenue'] = $metrics['total_revenue'];
    }

    // Total pemasukan seluruh hari ini
    $stmtToday = $pdo->query("
        SELECT COUNT(*) AS cnt, COALESCE(SUM(total_price), 0) AS rev
        FROM orders
        WHERE DATE(created_at) = CURDATE() AND status = 'verified'
    ");
    $todaySummary = $stmtToday->fetch();

    // Riwayat shift hari ini
    $stmtHistory = $pdo->query("
        SELECT * FROM barista_shifts
        WHERE shift_date = CURDATE()
        ORDER BY id DESC
    ");
    $todayShifts = $stmtHistory->fetchAll();

    // Daftar antrean pesanan
    $stmtOrders = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 60");
    $rows = $stmtOrders->fetchAll();
    foreach ($rows as &$r) {
        $r['items'] = json_decode($r['items_json'], true);
        unset($r['items_json']);
    }

    echo json_encode([
        'success'       => true,
        'orders'        => $rows,
        'activeShift'   => $activeShift ?: null,
        'todayRevenue'  => (int)$todaySummary['rev'],
        'todayVerified' => (int)$todaySummary['cnt'],
        'todayShifts'   => $todayShifts
    ]);
    exit;
}

// 4. Toggle Stempel Pesanan -> Mencatat nama barista yang menekan tombol stempel
if ($method === 'POST' && $action === 'toggle_stamp') {
    if (!isset($_SESSION['barista_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Sesi barista berakhir. Silakan login ulang.']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $queueNumber = trim($input['queueNumber'] ?? '');
    // Ambil nama barista penekan tombol (bisa dari parameter tombol atau sesi akun yang menekan)
    $stamperName = trim($input['stamperName'] ?? $_SESSION['barista_name']);
    $baristaId   = (int)$_SESSION['barista_id'];

    // Cek shift aktif milik akun ini, atau shift aktif yang sedang berjaga di kedai
    $stmtShift = $pdo->prepare("SELECT id FROM barista_shifts WHERE barista_id = :bid AND status = 'active' ORDER BY id DESC LIMIT 1");
    $stmtShift->execute([':bid' => $baristaId]);
    $activeShiftId = $stmtShift->fetchColumn();

    if (!$activeShiftId) {
        $stmtAnyShift = $pdo->query("SELECT id FROM barista_shifts WHERE status = 'active' ORDER BY id DESC LIMIT 1");
        $activeShiftId = $stmtAnyShift->fetchColumn();
    }

    if (!$activeShiftId) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Belum ada barista yang Clock In. Klik CLOCK IN SHIFT terlebih dahulu.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT status, shift_id FROM orders WHERE queue_number = :no LIMIT 1");
    $stmt->execute([':no' => $queueNumber]);
    $orderRow = $stmt->fetch();

    if (!$orderRow) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        exit;
    }

    if ($orderRow['status'] === 'pending') {
        $upd = $pdo->prepare("
            UPDATE orders
            SET status = 'verified', barista_name = :bname, shift_id = :sid
            WHERE queue_number = :no
        ");
        $upd->execute([
            ':bname' => $stamperName,
            ':sid'   => $activeShiftId,
            ':no'    => $queueNumber
        ]);
        $newStatus = 'verified';
    } else {
        $prevShiftId = $orderRow['shift_id'];
        $upd = $pdo->prepare("
            UPDATE orders
            SET status = 'pending', barista_name = NULL, shift_id = NULL
            WHERE queue_number = :no
        ");
        $upd->execute([':no' => $queueNumber]);
        $newStatus = 'pending';

        if ($prevShiftId) {
            $prevMetrics = getShiftMetrics($pdo, (int)$prevShiftId);
            $pdo->prepare("UPDATE barista_shifts SET total_orders = :to, total_revenue = :tr WHERE id = :sid")
                ->execute([':to' => $prevMetrics['total_orders'], ':tr' => $prevMetrics['total_revenue'], ':sid' => $prevShiftId]);
        }
    }

    // Sinkronkan angka live ke tabel barista_shifts
    $metrics = getShiftMetrics($pdo, (int)$activeShiftId);
    $updShift = $pdo->prepare("UPDATE barista_shifts SET total_orders = :to, total_revenue = :tr WHERE id = :sid");
    $updShift->execute([
        ':to'  => $metrics['total_orders'],
        ':tr'  => $metrics['total_revenue'],
        ':sid' => $activeShiftId
    ]);

    echo json_encode(['success' => true, 'status' => $newStatus]);
    exit;
}

// 5. Satu Endpoint Toggle Clock In <-> Clock Out Shift Barista
if ($method === 'POST' && $action === 'toggle_clock') {
    if (!isset($_SESSION['barista_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $baristaId   = (int)$_SESSION['barista_id'];
    $baristaName = $_SESSION['barista_name'];

    $stmtShift = $pdo->prepare("SELECT * FROM barista_shifts WHERE barista_id = :bid AND status = 'active' ORDER BY id DESC LIMIT 1");
    $stmtShift->execute([':bid' => $baristaId]);
    $activeShift = $stmtShift->fetch();

    if (!$activeShift) {
        $ins = $pdo->prepare("
            INSERT INTO barista_shifts (barista_id, barista_name, shift_date, clock_in, status)
            VALUES (:bid, :bname, CURDATE(), NOW(), 'active')
        ");
        $ins->execute([':bid' => $baristaId, ':bname' => $baristaName]);
        echo json_encode(['success' => true, 'mode' => 'clocked_in']);
    } else {
        $shiftId = (int)$activeShift['id'];
        $metrics = getShiftMetrics($pdo, $shiftId);

        $upd = $pdo->prepare("
            UPDATE barista_shifts
            SET clock_out = NOW(), total_orders = :to, total_revenue = :tr, status = 'closed'
            WHERE id = :sid
        ");
        $upd->execute([
            ':to'  => $metrics['total_orders'],
            ':tr'  => $metrics['total_revenue'],
            ':sid' => $shiftId
        ]);
        echo json_encode([
            'success'      => true,
            'mode'         => 'clocked_out',
            'totalOrders'  => $metrics['total_orders'],
            'totalRevenue' => $metrics['total_revenue']
        ]);
    }
    exit;
}

// 6. Bersihkan kartu antrean yang sudah selesai dari papan
if ($method === 'POST' && $action === 'clear_verified') {
    $pdo->exec("DELETE FROM orders WHERE status = 'verified'");
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Aksi tidak valid.']);