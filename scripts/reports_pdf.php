<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Admin']);
header('Content-Type: text/html; charset=utf-8');
echo '<h2>Profit Report</h2>';
$res = $mysqli->query("SELECT DATE(date) d, SUM(total_profit) p FROM profit_reports GROUP BY DATE(date) ORDER BY d DESC LIMIT 30");
echo '<table border="1" cellpadding="6"><tr><th>Date</th><th>Profit</th></tr>';
while($r = $res->fetch_assoc()) {
    echo '<tr><td>' . e($r['d']) . '</td><td>' . e(number_format((float)$r['p'], 2)) . '</td></tr>';
}
echo '</table>';
echo '<script>window.print()</script>';
