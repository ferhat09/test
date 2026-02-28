<?php
function log_audit($mysqli, $action, $table, $recordId)
{
    if (empty($_SESSION['user']['id'])) {
        return;
    }

    $stmt = $mysqli->prepare('INSERT INTO audit_logs (user_id, action, table_name, record_id, date) VALUES (?, ?, ?, ?, NOW())');
    $stmt->bind_param('issi', $_SESSION['user']['id'], $action, $table, $recordId);
    $stmt->execute();
    $stmt->close();
}
