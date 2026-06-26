<?php
// config/midtrans_config.php

require_once dirname(__FILE__) . '/../Midtrans/Config.php';
require_once dirname(__FILE__) . '/../Midtrans/Transaction.php';
require_once dirname(__FILE__) . '/../Midtrans/ApiRequestor.php';
require_once dirname(__FILE__) . '/../Midtrans/SnapApiRequestor.php';
require_once dirname(__FILE__) . '/../Midtrans/Notification.php';
require_once dirname(__FILE__) . '/../Midtrans/CoreApi.php';
require_once dirname(__FILE__) . '/../Midtrans/Snap.php';
require_once dirname(__FILE__) . '/../Midtrans/Sanitizer.php';

use Midtrans\Config;

// KONFIGURASI MIDTRANS
// GANTI DENGAN SERVER KEY KAMU DARI DASHBOARD MIDTRANS SANDBOX
Config::$serverKey = ''; 

// Set ke false untuk Sandbox
Config::$isProduction = false; 

// Set sanitasi (opsional)
Config::$isSanitized = true;

// Set 3DS transaction (opsional)
Config::$is3ds = true;
?>