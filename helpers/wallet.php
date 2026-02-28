<?php
function recalculate_shop_wallet($mysqli, $shopId)
{
    $orders = $mysqli->query("SELECT COALESCE(SUM(shop_price), 0) AS total FROM orders WHERE shop_id = " . (int) $shopId);
    $total = (float) $orders->fetch_assoc()['total'];

    $paidQuery = $mysqli->query("SELECT COALESCE(SUM(amount), 0) AS paid FROM settlements WHERE wallet_type='shop' AND wallet_ref_id=" . (int) $shopId . " AND type='in'");
    $paid = (float) $paidQuery->fetch_assoc()['paid'];

    $remaining = $total - $paid;
    $stmt = $mysqli->prepare('INSERT INTO shop_wallets (shop_id, total_orders, total_paid, remaining, updated_at) VALUES (?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE total_orders=VALUES(total_orders), total_paid=VALUES(total_paid), remaining=VALUES(remaining), updated_at=NOW()');
    $stmt->bind_param('iddd', $shopId, $total, $paid, $remaining);
    $stmt->execute();
    $stmt->close();
}

function recalculate_transporter_wallet($mysqli, $transporterId)
{
    $trips = $mysqli->query("SELECT COUNT(*) AS trips, COALESCE(SUM(transporter_amount), 0) AS due FROM trips WHERE transporter_id = " . (int) $transporterId . " AND status IN ('Confirmed', 'Started', 'Completed', 'Closed')");
    $row = $trips->fetch_assoc();
    $totalTrips = (int) $row['trips'];
    $due = (float) $row['due'];

    $paidQuery = $mysqli->query("SELECT COALESCE(SUM(amount), 0) AS paid FROM settlements WHERE wallet_type='transporter' AND wallet_ref_id=" . (int) $transporterId . " AND type='out'");
    $paid = (float) $paidQuery->fetch_assoc()['paid'];

    $remaining = $due - $paid;
    $stmt = $mysqli->prepare('INSERT INTO transporter_wallets (transporter_id, total_trips, total_due, total_paid, remaining, updated_at) VALUES (?, ?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE total_trips=VALUES(total_trips), total_due=VALUES(total_due), total_paid=VALUES(total_paid), remaining=VALUES(remaining), updated_at=NOW()');
    $stmt->bind_param('iiddd', $transporterId, $totalTrips, $due, $paid, $remaining);
    $stmt->execute();
    $stmt->close();
}
