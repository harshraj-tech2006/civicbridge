<?php
/**
 * CivicBridge - Shared Page Header
 *
 * Includes HTML5 metadata, modern Google Fonts, Bootstrap 5, Font Awesome 6,
 * custom design-system & animation stylesheets, and the main navigation bar.
 */

require_once __DIR__ . '/functions.php';
startSessionIfNeeded();

$documentTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' | ' . APP_NAME
    : APP_NAME . ' – ' . APP_TAGLINE;

$metaDescription = isset($pageDescription) && $pageDescription !== ''
    ? $pageDescription
    : 'CivicBridge empowers students, teachers, college staff, volunteers, and citizens to report real-world community problems and collaborate on lasting solutions.';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <title><?= e($documentTitle) ?></title>

    <!-- Google Fonts: Plus Jakarta Sans, Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Font Awesome 6 via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- CivicBridge Design System & Animations -->
    <link rel="stylesheet" href="<?= e(baseUrl('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(baseUrl('assets/css/animations.css')) ?>">
</head>
<body class="cb-body">
<?php require __DIR__ . '/navbar.php'; ?>

<?php $flash = getFlash(); ?>
<?php if ($flash !== null): ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>
