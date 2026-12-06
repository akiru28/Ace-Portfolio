<?php
require_once __DIR__ . '/bootstrap.php';

admin_redirect(!empty($_SESSION['admin_user_id']) ? 'dashboard.php' : 'login.php');
