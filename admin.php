<?php
include 'config.php';
// Opsional: Tambahkan logika login admin di sini

// Ambil statistik ringkas
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();
$total_balance = $conn->query("SELECT SUM(balance) as total FROM users")->fetch_assoc();
$logs = $conn->query("SELECT game_logs.*, users.username FROM game_logs JOIN users ON game_logs.user_id = users.id ORDER BY created_at DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard - Slot Control</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .card-container { display: flex; gap: 20px; margin-bottom: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; flex: 1; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
        .btn-edit { background: #27ae60; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
    </style>
</head>
<body>
    <h1>Pusat Kendali Slot</h1>
    
    <div class="card-container">
        <div class="card">
            <h3>Total Pemain</h3>
            <p><?php echo $total_users['total']; ?> Orang</p>
        </div>
        <div class="card">
            <h3>Total Saldo Member</h3>
            <p>IDR <?php echo number_format($total_balance['total'], 0, ',', '.'); ?></p>
        </div>
    </div>

    <h2>10 Aktivitas Spin Terakhir</h2>
    <table>
        <tr>
            <th>Username</th>
            <th>Bet</th>
            <th>Win</th>
            <th>Hasil</th>
            <th>Waktu</th>
        </tr>
        <?php while($row = $logs->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo number_format($row['bet_amount']); ?></td>
            <td style="color: <?php echo $row['win_amount'] > 0 ? 'green' : 'red'; ?>">
                <?php echo number_format($row['win_amount']); ?>
            </td>
            <td><?php echo $row['result_symbols']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="manage_users.php" class="btn-edit">Kelola Saldo User</a>
</body>
</html>
