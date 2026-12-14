<?php
require_once 'config.php';
require_once 'includes/security.php';
require_role('resident');
$pageTitle = 'Resident dashboard';
require 'includes/header.php';
?>
<section class="card wide">
<h1>Resident dashboard</h1><p class="muted">You are signed in with a resident account.</p>
<div class="stats"><div class="stat">Account<strong>Active</strong></div><div class="stat">Access level<strong>Resident</strong></div></div>
<div class="actions"><a class="btn" href="logout.php">Sign out</a></div>
</section>
<?php require 'includes/footer.php'; ?>
