<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jalan Rusak Map</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="/css/style.css">

    <!-- LEAFLET CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<?php
    $isLoggedIn = session()->get('logged_in');
    $username   = session()->get('username');
    $role       = session()->get('role');
?>

<!-- NAVBAR -->
<div class="navbar">
    <div>
        <strong>🚧 Jalan Rusak</strong>
    </div>

    <div>
        <?php if($isLoggedIn): ?>
            <span style="font-size: 13px; margin-right:10px;">
                Halo, <?= esc($username) ?>
            </span>

            <?php if($role === 'admin'): ?>
                <span style="font-size: 11px; background:#fff; color:#4CAF50; padding:3px 6px; border-radius:5px;">
                    ADMIN
                </span>
            <?php endif; ?>

            <a href="/logout">Logout</a>
        <?php else: ?>
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        <?php endif; ?>
    </div>
</div>

<!-- KIRIM STATUS LOGIN KE JS -->
<script>
    window.isLoggedIn = <?= $isLoggedIn ? 'true' : 'false' ?>;
</script>