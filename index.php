<?php
require_once 'config.php';
require_once 'includes/security.php';
if (current_user()) redirect_dashboard();
header('Location: login.php');
exit;
