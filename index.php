<?php
/**
 * CivicBridge - Homepage
 *
 * Smart Community Problem Solving Platform.
 * Preserves existing PDO database integration via tryDBConnection() and
 * seamlessly falls back to clearly labeled demo data when no live records exist.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
$activePage = 'home';

// Attempt safe PDO connection without crashing if database.sql is not yet imported
$pdo = tryDBConnection();
$impactData = getImpactMetrics($pdo);
$reportsData = getHomepageReports($pdo);
$communityRoles = getCommunityRoles();

require __DIR__ . '/includes/header.php';
?>

<main id="top">
    <!-- ====================================================================
         Animated Hero Section
         ==================================================================== -->
    <section class="cb-hero">
        <div class="cb-hero-bg" aria-hidden="true">
            <div class="cb-hero-grid"></div>
            <div class="cb-orb cb-orb-blue"></div>
            <div class="cb-orb cb-orb-teal"></div>
        </div>

        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <!-- Hero Copy & CTAs -->
                <div class="col-lg-6">
                    <div class="cb-hero-pill mb-4 cb-reveal">
                        <span class="cb-pulse-dot" aria-hidden="true"></span>
                        <span>Smart Civic Technology &bull; Campus &amp; Neighborhoods</span>
                    </div>

                    <h1 class="cb-hero-title mb-3 cb-reveal cb-delay-1">
                        Together We Build <span class="cb-text-gradient">Better Communities</span>
                    </h1>

                    <p class="cb-hero-desc mb-4 cb-reveal cb-delay-2">
                        CivicBridge unites students, teachers, college staff, volunteers, and citizens in one transparent workspace to report real-world infrastructure and safety issues, rally support, and verify every resolution.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-4 cb-reveal cb-delay-3">
                        <button
                            type="button"
                            class="btn btn-cb-primary btn-lg px-4 py-3"
                            data-bs-toggle="modal"
                            data-bs-target="#reportModal"
                        >
                            <i class="fa-solid fa-bullhorn me-2"></i>Report a Problem
                        </button>
                        <a href="#recent-reports" class="btn btn-cb-outline btn-lg px-4 py-3">
                            <i class="fa-solid fa-compass me-2 text-teal"></i>Explore Issues
                        </a>
                    </div>

                    <div class="cb-trust-strip cb-reveal cb-delay-4">
                        <span><i class="fa-solid fa-circle-check text-teal me-1"></i>5 Community Roles</span>
                        <span><i class="fa-solid fa-circle-check text-teal me-1"></i>Live Status Tracking</span>
                        <span><i class="fa-solid fa-circle-check text-teal me-1"></i>Core PHP + MySQL PDO</span>
                    </div>
                </div>

                <!-- Hero Right: Floating Visuals + Civic Network Illustration -->
                <div class="col-lg-6 cb-reveal cb-delay-2">
                    <div class="cb-hero-stage">
                        <!-- Floating Visual Chip Top -->
                        <div class="cb-float-chip cb-float-chip-top cb-float-slow">
                            <i class="fa-solid fa-bolt text-teal"></i>
                            <span>48h Avg Response</span>
                        </div>

                        <!-- Main Glassmorphism Civic Hub Card -->
                        <div class="cb-hub-card">
                            <div class="cb-hub-header">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="cb-window-dots" aria-hidden="true">
                                        <span></span><span></span><span></span>
                                    </div>
                                    <span class="small fw-semibold">CivicBridge Collaboration Hub</span>
                                </div>
                                <span class="cb-demo-tag">
                                    <i class="fa-solid fa-tower-broadcast"></i>
                                    <?= $reportsData['is_demo'] ? 'Demo Feed' : 'Live DB' ?>
                                </span>
                            </div>

                            <!-- Creative SVG Community Problem-Solving Network Illustration -->
                            <div class="cb-network-diagram" aria-label="Community Collaboration Network Illustration">
                                <svg class="cb-network-svg" viewBox="0 0 460 155" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Connected civic roles solving problems">
                                    <!-- Animated Connection Paths -->
                                    <path d="M68 38 C135 38, 165 77, 230 77" stroke="#60A5FA" stroke-width="2" class="cb-svg-flow-line"/>
                                    <path d="M68 118 C135 118, 165 77, 230 77" stroke="#5EEAD4" stroke-width="2" class="cb-svg-flow-line"/>
                                    <path d="M392 38 C325 38, 295 77, 230 77" stroke="#5EEAD4" stroke-width="2" class="cb-svg-flow-line"/>
                                    <path d="M392 118 C325 118, 295 77, 230 77" stroke="#60A5FA" stroke-width="2" class="cb-svg-flow-line"/>

                                    <!-- Left Stakeholder Pills -->
                                    <rect x="12" y="20" width="96" height="36" rx="10" fill="rgba(37,99,235,0.28)" stroke="rgba(147,197,253,0.45)"/>
                                    <text x="60" y="42" text-anchor="middle" fill="#FFFFFF" font-size="11.5" font-weight="600" font-family="Inter, sans-serif">Students</text>

                                    <rect x="12" y="100" width="96" height="36" rx="10" fill="rgba(20,184,166,0.25)" stroke="rgba(94,234,212,0.45)"/>
                                    <text x="60" y="122" text-anchor="middle" fill="#FFFFFF" font-size="11.5" font-weight="600" font-family="Inter, sans-serif">Citizens</text>

                                    <!-- Center CivicBridge Hub Node -->
                                    <circle cx="230" cy="77" r="34" fill="rgba(37,99,235,0.25)" stroke="rgba(94,234,212,0.6)" stroke-width="1.5"/>
                                    <circle cx="230" cy="77" r="24" fill="#2563EB"/>
                                    <path d="M217 83 C222 71, 238 71, 243 83" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round"/>
                                    <line x1="215" y1="84" x2="245" y2="84" stroke="#5EEAD4" stroke-width="2.2" stroke-linecap="round"/>

                                    <!-- Right Stakeholder Pills -->
                                    <rect x="352" y="20" width="96" height="36" rx="10" fill="rgba(20,184,166,0.25)" stroke="rgba(94,234,212,0.45)"/>
                                    <text x="400" y="42" text-anchor="middle" fill="#FFFFFF" font-size="11.5" font-weight="600" font-family="Inter, sans-serif">College Staff</text>

                                    <rect x="352" y="100" width="96" height="36" rx="10" fill="rgba(37,99,235,0.28)" stroke="rgba(147,197,253,0.45)"/>
                                    <text x="400" y="122" text-anchor="middle" fill="#FFFFFF" font-size="11.5" font-weight="600" font-family="Inter, sans-serif">Volunteers</text>
                                </svg>
                            </div>

                            <!-- Live Snapshot Rows -->
                            <div class="cb-hub-feed">
                                <div class="cb-hub-item">
                                    <span class="cb-icon-box cb-accent-teal">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <span class="fw-semibold small text-truncate">North Campus Streetlights</span>
                                            <span class="cb-badge-status badge-status-progress">In Progress</span>
                                        </div>
                                        <div class="small text-secondary text-truncate">Assigned to Maintenance &bull; 48 supports</div>
                                    </div>
                                </div>

                                <div class="cb-hub-item">
                                    <span class="cb-icon-box cb-accent-emerald">
                                        <i class="fa-solid fa-droplet"></i>
                                    </span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <span class="fw-semibold small text-truncate">Academic Wing Water Dispenser</span>
                                            <span class="cb-badge-status badge-status-resolved">Resolved</span>
                                        </div>
                                        <div class="small text-secondary text-truncate">Verified by Faculty &bull; Closed in 18 hrs</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Visual Chip Bottom -->
                        <div class="cb-float-chip cb-float-chip-bottom cb-float-delayed">
                            <i class="fa-solid fa-circle-check text-primary"></i>
                            <span>92% Resolution Rate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================================
         Impact Statistics Section
         ==================================================================== -->
    <section id="impact" class="cb-impact-band">
        <div class="container position-relative">
            <div class="row align-items-end justify-content-between g-3 mb-4">
                <div class="col-lg-8 cb-reveal">
                    <span class="cb-stat-tag d-inline-block mb-2">
                        <i class="fa-solid fa-chart-line me-1"></i>
                        <?= $impactData['is_demo'] ? 'Illustrative Demo Statistics' : 'Live Database Metrics' ?>
                    </span>
                    <h2 class="cb-section-title text-white mb-2">Measurable Community Impact</h2>
                    <p class="text-white-50 mb-0">
                        Real-time visibility across campus facilities and neighborhood infrastructure—keeping every stakeholder aligned.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end cb-reveal cb-delay-1">
                    <a href="#recent-reports" class="btn btn-cb-glass btn-sm px-3 py-2">
                        View Live Feed <i class="fa-solid fa-arrow-down ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="cb-impact-grid">
                <?php foreach ($impactData['items'] as $idx => $metric): ?>
                    <div class="cb-stat-card cb-reveal cb-delay-<?= min(4, $idx + 1) ?>">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="cb-icon-box cb-accent-<?= e($metric['accent']) ?>">
                                <i class="fa-solid <?= e($metric['icon']) ?>"></i>
                            </span>
                            <span class="cb-stat-tag"><?= e($metric['tag']) ?></span>
                        </div>
                        <div
                            class="cb-stat-number"
                            data-counter-target="<?= e((string) $metric['value']) ?>"
                            data-counter-suffix="<?= e($metric['suffix']) ?>"
                        >
                            <?= e(number_format((int) $metric['value']) . $metric['suffix']) ?>
                        </div>
                        <div class="cb-stat-label"><?= e($metric['label']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====================================================================
         How It Works Section
         ==================================================================== -->
    <section id="how-it-works" class="cb-section cb-surface-alt">
        <div class="container">
            <div class="text-center mb-5 cb-reveal">
                <span class="cb-section-eyebrow">Workflow Architecture</span>
                <h2 class="cb-section-title mb-2">How CivicBridge Works</h2>
                <p class="cb-section-subtitle mx-auto mb-0">
                    Every submitted issue moves cleanly through four structured stages from discovery to verified community closure.
                </p>
            </div>

            <div class="cb-steps-wrapper">
                <div class="cb-steps-connector" aria-hidden="true"></div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-3 cb-reveal cb-delay-1">
                        <div class="cb-card cb-step-card h-100 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="cb-icon-box cb-accent-blue">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </span>
                                <span class="cb-step-num">STEP 01</span>
                            </div>
                            <h5 class="fw-bold mb-2">Submit Report</h5>
                            <p class="text-secondary small mb-0 lh-lg">
                                Capture the issue title, category, exact landmark location, and urgency level in under 60 seconds.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 cb-reveal cb-delay-2">
                        <div class="cb-card cb-step-card h-100 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="cb-icon-box cb-accent-teal">
                                    <i class="fa-solid fa-thumbs-up"></i>
                                </span>
                                <span class="cb-step-num">STEP 02</span>
                            </div>
                            <h5 class="fw-bold mb-2">Community Validation</h5>
                            <p class="text-secondary small mb-0 lh-lg">
                                Students, teachers, and residents upvote critical reports and contribute helpful location context.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 cb-reveal cb-delay-3">
                        <div class="cb-card cb-step-card h-100 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="cb-icon-box cb-accent-indigo">
                                    <i class="fa-solid fa-people-carry-box"></i>
                                </span>
                                <span class="cb-step-num">STEP 03</span>
                            </div>
                            <h5 class="fw-bold mb-2">Smart Dispatch</h5>
                            <p class="text-secondary small mb-0 lh-lg">
                                College staff and volunteer squads claim tasks, update progress status, and post official timelines.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 cb-reveal cb-delay-4">
                        <div class="cb-card cb-step-card h-100 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="cb-icon-box cb-accent-emerald">
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <span class="cb-step-num">STEP 04</span>
                            </div>
                            <h5 class="fw-bold mb-2">Verified Resolution</h5>
                            <p class="text-secondary small mb-0 lh-lg">
                                Resolved tickets automatically notify supporters and update campus-wide community impact metrics.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====================================================================
         Community Reports Feed
         ==================================================================== -->
    <section id="recent-reports" class="cb-section">
        <div class="container">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-end gap-3 mb-4 cb-reveal">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="cb-section-eyebrow mb-0">Issue Tracker</span>
                        <?php if ($reportsData['is_demo']): ?>
                            <span class="cb-demo-tag">
                                <i class="fa-solid fa-flask"></i> Demo Data Preview
                            </span>
                        <?php endif; ?>
                    </div>
                    <h2 class="cb-section-title mb-1">Recent Community Reports</h2>
                    <p class="text-secondary mb-0">
                        Filter by resolution status, search keywords, test upvotes, or publish a live preview report.
                    </p>
                </div>

                <!-- Interactive Filter Pills + Search -->
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2">
                    <div class="cb-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input
                            type="search"
                            id="reportSearchInput"
                            class="form-control cb-search-input"
                            placeholder="Search reports or locations..."
                            aria-label="Search community reports"
                        >
                    </div>
                    <div class="cb-filter-bar" role="group" aria-label="Filter reports by status">
                        <button type="button" class="cb-filter-btn active" data-report-filter="all">All</button>
                        <button type="button" class="cb-filter-btn" data-report-filter="open">Open</button>
                        <button type="button" class="cb-filter-btn" data-report-filter="in_review">In Review</button>
                        <button type="button" class="cb-filter-btn" data-report-filter="in_progress">In Progress</button>
                        <button type="button" class="cb-filter-btn" data-report-filter="resolved">Resolved</button>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="demoReportsGrid">
                <?php foreach ($reportsData['reports'] as $idx => $report): ?>
                    <?php
                    $statusBadge = getStatusBadge($report['status']);
                    $priorityBadge = getPriorityBadge($report['priority']);
                    ?>
                    <div class="col-md-6 col-lg-4 cb-reveal cb-delay-<?= min(3, ($idx % 3) + 1) ?>" data-report-status="<?= e($report['status']) ?>">
                        <article class="cb-card h-100 p-4 d-flex flex-column">
                            <!-- Category & Status -->
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <span class="cb-category-pill">
                                    <i class="fa-solid <?= e($report['category_icon']) ?> text-teal"></i>
                                    <?= e($report['category']) ?>
                                </span>
                                <span class="cb-badge-status <?= e($statusBadge['class']) ?>">
                                    <?php if ($statusBadge['is_live']): ?>
                                        <span class="cb-pulse-dot" aria-hidden="true"></span>
                                    <?php else: ?>
                                        <i class="fa-solid <?= e($statusBadge['icon']) ?>"></i>
                                    <?php endif; ?>
                                    <?= e($statusBadge['label']) ?>
                                </span>
                            </div>

                            <!-- Title & Description -->
                            <h5 class="fw-bold mb-2">
                                <?= e($report['title']) ?>
                            </h5>
                            <p class="text-secondary small mb-3 flex-grow-1 lh-lg">
                                <?= e($report['description']) ?>
                            </p>

                            <!-- Location & Priority -->
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small mb-3 pb-3 border-bottom">
                                <span class="text-secondary">
                                    <i class="fa-solid fa-location-dot text-teal me-1"></i>
                                    <?= e($report['location']) ?>
                                </span>
                                <span class="cb-priority-dot <?= e($priorityBadge['class']) ?>">
                                    <i class="fa-solid fa-flag me-1"></i><?= e($priorityBadge['label']) ?>
                                </span>
                            </div>

                            <!-- Footer Actions -->
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="small">
                                    <div class="fw-semibold"><?= e($report['reporter_name']) ?></div>
                                    <div class="text-secondary small">
                                        <?= e($report['reporter_role']) ?> &bull; <?= e($report['time_label']) ?>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <button
                                        type="button"
                                        class="cb-inspect-btn"
                                        data-bs-toggle="modal"
                                        data-bs-target="#issueDetailModal"
                                        data-issue-id="<?= e((string) $report['id']) ?>"
                                        data-issue-category="<?= e($report['category']) ?>"
                                        data-issue-title="<?= e($report['title']) ?>"
                                        data-issue-desc="<?= e($report['description']) ?>"
                                        data-issue-location="<?= e($report['location']) ?>"
                                        data-issue-reporter="<?= e($report['reporter_name'] . ' (' . $report['reporter_role'] . ')') ?>"
                                        data-issue-priority="<?= e($priorityBadge['label']) ?>"
                                        data-issue-status-class="<?= e($statusBadge['class']) ?>"
                                        data-issue-status-label="<?= e($statusBadge['label']) ?>"
                                    >
                                        Details
                                    </button>
                                    <button
                                        type="button"
                                        class="cb-support-btn"
                                        aria-pressed="false"
                                        title="Upvote this community issue"
                                    >
                                        <i class="fa-solid fa-thumbs-up me-1"></i>
                                        <span class="support-count"><?= e((string) $report['supports']) ?></span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="reportsEmptyState" class="text-center py-5 d-none">
                <i class="fa-regular fa-folder-open fs-2 text-secondary mb-2"></i>
                <p class="text-secondary mb-0">No reports match your current filter or search query.</p>
            </div>
        </div>
    </section>

    <!-- ====================================================================
         User Categories Section
         ==================================================================== -->
    <section id="roles" class="cb-section cb-surface-alt">
        <div class="container">
            <div class="text-center mb-5 cb-reveal">
                <span class="cb-section-eyebrow">Stakeholder Ecosystem</span>
                <h2 class="cb-section-title mb-2">Built for Every Community Role</h2>
                <p class="cb-section-subtitle mx-auto mb-0">
                    Tailored capabilities empower each group—from students flagging campus hazards to staff coordinating rapid repairs.
                </p>
            </div>

            <div class="cb-roles-grid">
                <?php foreach ($communityRoles as $idx => $roleCard): ?>
                    <div class="cb-card p-4 cb-reveal cb-delay-<?= min(4, ($idx % 3) + 1) ?>">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="cb-icon-box cb-accent-<?= e($roleCard['accent']) ?>">
                                    <i class="fa-solid <?= e($roleCard['icon']) ?>"></i>
                                </span>
                                <div>
                                    <h5 class="fw-bold mb-0"><?= e($roleCard['role']) ?></h5>
                                    <span class="cb-role-tag d-inline-block mt-1"><?= e($roleCard['badge']) ?></span>
                                </div>
                            </div>
                        </div>

                        <p class="text-secondary small mb-3 lh-lg">
                            <?= e($roleCard['summary']) ?>
                        </p>

                        <ul class="list-unstyled cb-role-list mb-0">
                            <?php foreach ($roleCard['permissions'] as $perm): ?>
                                <li>
                                    <i class="fa-solid fa-check"></i>
                                    <?= e($perm) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ====================================================================
         Closing Call-To-Action Section
         ==================================================================== -->
    <section class="cb-section">
        <div class="container">
            <div class="cb-cta-card p-4 p-md-5 cb-reveal">
                <div class="row align-items-center g-4 position-relative">
                    <div class="col-lg-8">
                        <span class="cb-stat-tag d-inline-block mb-3">
                            <i class="fa-solid fa-rocket me-1"></i> Ready for Campus &amp; Civic Deployment
                        </span>
                        <h2 class="cb-section-title text-white mb-2">
                            Turn Everyday Issues Into Collective Progress
                        </h2>
                        <p class="text-white-50 mb-0 lh-lg">
                            Start reporting campus or neighborhood challenges, collaborate with local volunteers, and track verified resolutions on CivicBridge.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                        <button
                            type="button"
                            class="btn btn-cb-light px-4 py-3"
                            data-bs-toggle="modal"
                            data-bs-target="#reportModal"
                        >
                            <i class="fa-solid fa-bullhorn me-2"></i>Report an Issue
                        </button>
                        <button
                            type="button"
                            class="btn btn-cb-glass px-4 py-3"
                            data-bs-toggle="modal"
                            data-bs-target="#authModal"
                            data-auth-tab="register"
                        >
                            <i class="fa-solid fa-user-plus me-2"></i>Register Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
