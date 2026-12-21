<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OlympiaRx — Compounding Orders</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f7f9fc; color: #222; }
        h1 { margin-bottom: 6px; }
        p { color: #555; margin-top: 0; }
        table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        th, td { padding: 12px 14px; border-bottom: 1px solid #e5e9f0; text-align: left; }
        th { background: #1e293b; color: #fff; font-size: 13px; text-transform: uppercase; letter-spacing: 0.4px; }
        tr:hover { background: #f1f5f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #e2e8f0; }
    </style>
</head>
<body>
    <h1>OlympiaRx — Compounding Orders</h1>
    <p>Live data from MariaDB on EC2 via CodeIgniter 3 | <a href="/index.php/orders/api">View JSON API</a></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Clinic</th>
                <th>Medication</th>
                <th>SKU</th>
                <th>Type</th>
                <th>Beyond-Use Date</th>
                <th>Qty</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['id']) ?></td>
                    <td><?= htmlspecialchars($order['clinic_name']) ?></td>
                    <td><?= htmlspecialchars($order['medication_name']) ?></td>
                    <td><?= htmlspecialchars($order['sku']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($order['compound_type']) ?></span></td>
                    <td><?= htmlspecialchars($order['beyond_use_date']) ?></td>
                    <td><?= htmlspecialchars($order['quantity']) ?></td>
                    <td><?= htmlspecialchars($order['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
