<?php
/**
 * CivicBridge - Sticky Glassmorphism Navigation Bar
 */

$activePage = $activePage ?? 'home';
$user = currentUser();
?>
<nav class="navbar navbar-expand-lg sticky-top cb-navbar" id="cbNavbar" aria-label="Primary Navigation">
    <div class="container">
        <!-- Brand Logo & Wordmark -->
        <a class="navbar-brand d-flex align-items-center gap-2 cb-brand-link" href="<?= e(baseUrl('index.php')) ?>">
            <img src="<?= e(baseUrl('assets/images/civicbridge-logo.svg')) ?>" alt="CivicBridge Logo" width="40" height="40" class="cb-brand-logo">
            <span class="cb-brand-text">
                <span class="cb-brand-name">Civic<span>Bridge</span></span>
                <small class="cb-brand-sub d-none d-sm-block">Smart Civic Tech Platform</small>
            </span>
        </a>

        <!-- Mobile Right Controls: Theme Toggle + Hamburger -->
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <button
                type="button"
                class="cb-theme-toggle"
                data-theme-toggle
                aria-label="Toggle color theme"
                title="Switch Light / Dark Mode"
            >
                <i class="fa-solid fa-moon theme-icon-moon"></i>
                <i class="fa-solid fa-sun theme-icon-sun"></i>
            </button>

            <button
                class="cb-hamburger navbar-toggler"
                id="cbNavToggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#cbMainNavbar"
                aria-controls="cbMainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="cb-hamburger-line"></span>
                <span class="cb-hamburger-line"></span>
                <span class="cb-hamburger-line"></span>
            </button>
        </div>

        <!-- Navigation Links & Actions -->
        <div class="collapse navbar-collapse" id="cbMainNavbar">
            <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link cb-nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(baseUrl('index.php#top')) ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cb-nav-link" href="<?= e(baseUrl('index.php#impact')) ?>">Impact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cb-nav-link" href="<?= e(baseUrl('index.php#how-it-works')) ?>">How It Works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cb-nav-link" href="<?= e(baseUrl('index.php#recent-reports')) ?>">Reports</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link cb-nav-link" href="<?= e(baseUrl('index.php#roles')) ?>">Community</a>
                </li>
            </ul>

            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 pb-2 pb-lg-0">
                <!-- Desktop Theme Toggle -->
                <button
                    type="button"
                    class="cb-theme-toggle d-none d-lg-inline-flex"
                    data-theme-toggle
                    aria-label="Toggle color theme"
                    title="Switch Light / Dark Mode"
                >
                    <i class="fa-solid fa-moon theme-icon-moon"></i>
                    <i class="fa-solid fa-sun theme-icon-sun"></i>
                </button>

                <?php if ($user !== null): ?>
                    <span class="cb-user-pill">
                        <i class="fa-solid fa-circle-user text-teal me-1"></i>
                        <?= e($user['full_name'] ?? 'Member') ?>
                    </span>
                    <button
                        type="button"
                        class="btn btn-cb-primary btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#reportModal"
                    >
                        <i class="fa-solid fa-plus me-1"></i> Report Issue
                    </button>
                <?php else: ?>
                    <button
                        type="button"
                        class="btn btn-cb-ghost btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#authModal"
                        data-auth-tab="login"
                    >
                        <i class="fa-regular fa-right-to-bracket me-1"></i> Login
                    </button>
                    <button
                        type="button"
                        class="btn btn-cb-primary btn-sm px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#authModal"
                        data-auth-tab="register"
                    >
                        <i class="fa-solid fa-user-plus me-1"></i> Register
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
