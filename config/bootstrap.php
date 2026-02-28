<?php
session_start();

date_default_timezone_set('Africa/Algiers');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/common.php';
require_once __DIR__ . '/../helpers/audit.php';
require_once __DIR__ . '/../helpers/wallet.php';
