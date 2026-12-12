<?php
require_once __DIR__ . '/config/auth.php';
header('Location: ' . getAdminUrl('login.php'));
exit;
