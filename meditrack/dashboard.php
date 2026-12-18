<?php
require_once __DIR__ . '/includes/config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title><?= htmlspecialchars($brand['name']) ?> — <?= htmlspecialchars($brand['tagline']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
</head>
<body>
    <div class="layout">
        <?php include __DIR__ . '/includes/layout/sidebar.php'; ?>

        <main class="main">
            <div class="container">

                <!-- DESKTOP -->
                <div class="desktop-only">
                    <?php include __DIR__ . '/includes/layout/header.php'; ?>
                    <?php include __DIR__ . '/includes/components/desktop_cards.php'; ?>
                </div>

                <!-- MOBILE -->
                <div class="mobile-only" style="display:none;">
                    <?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>
                    <?php include __DIR__ . '/includes/components/mobile_cards.php'; ?>
                </div>

            </div>
        </main>
    </div>

    <?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
    <?php include __DIR__ . '/includes/components/analisis_card.php'; ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>