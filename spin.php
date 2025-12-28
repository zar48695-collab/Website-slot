<?php
include 'config.php';

$user_id = 1;
$bet = (int)$_POST['bet'];

// Ambil saldo dan data freespin
$res = $conn->query("SELECT balance, status_akun, freespin_remains FROM users WHERE id = $user_id");
$user = $res->fetch_assoc();

$is_freespin = ($user['freespin_remains'] > 0);
$current_freespin_count = $user['freespin_remains'];

// Jika bukan freespin, potong saldo. Jika freespin, kurangi kuota freespin.
if (!$is_freespin) {
    if ($user['balance'] < $bet) {
        echo json_encode(['status' => 'error', 'message' => 'Saldo habis!']);
        exit;
    }
    $conn->query("UPDATE users SET balance = balance - $bet WHERE id = $user_id");
} else {
    $current_freespin_count--;
    $conn->query("UPDATE users SET freespin_remains = $current_freespin_count WHERE id = $user_id");
}

// Logika Kemenangan & Trigger Freespin Baru
$chance = rand(1, 100);
$trigger_freespin = ($chance <= 5); // 5% peluang dapet Scatter/Freespin
$win_amount = 0;

if ($trigger_freespin) {
    // Berikan 10 putaran gratis jika dapat scatter
    $conn->query("UPDATE users SET freespin_remains = freespin_remains + 10 WHERE id = $user_id");
    $msg = "SCATTER! ANDA DAPAT 10 FREESPIN";
}

// ... Logika penentuan simbol dan hitung kemenangan ...

echo json_encode([
    'status' => 'success',
    'is_freespin' => $is_freespin,
    'freespin_left' => $current_freespin_count,
    'message' => isset($msg) ? $msg : ''
    // ... data lainnya ...
]);
