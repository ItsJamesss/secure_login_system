<?php
require_once 'config.php';
require_once 'includes/security.php';
require_role('admin');
$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$pageTitle = 'Admin dashboard';
require 'includes/header.php';
?>
<section class="card wide">
<h1>Admin dashboard</h1><p class="muted">Administrator-only area.</p>
<div class="stats"><div class="stat">Registered accounts<strong><?= $count ?></strong></div><div class="stat">Your role<strong>Administrator</strong></div></div>
<div class="actions"><a class="btn" href="logout.php">Sign out</a></div>
</section>
<?php require 'includes/footer.php'; ?>
