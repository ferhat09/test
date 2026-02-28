<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_role(['Transporter']);
$tripId = (int) ($_GET['id'] ?? 0);
$mysqli->query("UPDATE trips SET status='Started' WHERE id=$tripId");
$mysqli->query("UPDATE orders SET status='In Transit' WHERE trip_id=$tripId AND status='Assigned'");
log_audit($mysqli, 'start_trip', 'trips', $tripId);
flash('success', 'تم بدء الرحلة.');
redirect('/views/trips/show.php?id=' . $tripId);
