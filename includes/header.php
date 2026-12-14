<?php require_once __DIR__ . '/security.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Secure Login') ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="shell">
<header class="topbar"><a class="brand" href="index.php">SecurePortal</a>
<?php if (current_user()): ?><span><?= e(current_user()['full_name']) ?> · <?= e(ucfirst(current_user()['role'])) ?> <form style="display:inline" method="post" action="logout.php"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><button style="border:0;background:none;color:#2457c5;cursor:pointer" type="submit">Sign out</button></form></span><?php endif; ?>
</header>
<main class="main">
