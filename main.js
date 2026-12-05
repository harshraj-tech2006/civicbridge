/**
 * CivicBridge - Core Interactive JavaScript
 *
 * Handles theme switching, smooth navigation & mobile menu auto-close,
 * report filtering/search, interactive demo upvotes, issue inspector modal,
 * and interactive demo auth & report submission flows.
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initSmoothNavigation();
    initReportFiltersAndSearch();
    initDemoSupportButtons();
    initIssueInspectorModal();
    initAuthModal();
    initDemoReportForm();
});

/**
 * Toggle between Light Mode and Deep Navy Dark Mode with localStorage persistence.
 */
function initThemeToggle() {
    const htmlEl = document.documentElement;
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    const savedTheme = localStorage.getItem('cb-theme');

    if (savedTheme === 'dark' || savedTheme === 'light') {
        htmlEl.setAttribute('data-theme', savedTheme);
    }

    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = htmlEl.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            htmlEl.setAttribute('data-theme', next);
            localStorage.setItem('cb-theme', next);
        });
    });
}

/**
 * Smooth scrolling for in-page section links and automatic collapse of mobile navbar.
 */
function initSmoothNavigation() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const navbarCollapse = document.getElementById('cbMainNavbar');
    const navLinks = document.querySelectorAll('.cb-nav-link, a[href^="#"]');

    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href') || '';
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) {
                return;
            }

            const targetId = href.slice(hashIndex + 1);
            if (!targetId) {
                return;
            }

            const targetEl = document.getElementById(targetId);
            if (!targetEl) {
                return;
            }

            // Only intercept when target exists on current page
            event.preventDefault();
            targetEl.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'start',
            });

            if (navbarCollapse && navbarCollapse.classList.contains('show') && window.bootstrap) {
                const collapseInstance = window.bootstrap.Collapse.getOrCreateInstance(navbarCollapse);
                collapseInstance.hide();
            }
        });
    });
}

/**
 * Filter community report cards by status pill and live search query.
 */
function initReportFiltersAndSearch() {
    const filterButtons = document.querySelectorAll('[data-report-filter]');
    const searchInput = document.getElementById('reportSearchInput');
    const grid = document.getElementById('demoReportsGrid');
    const emptyState = document.getElementById('reportsEmptyState');

    if (!grid) {
        return;
    }

    let activeStatus = 'all';

    const applyFilters = () => {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const items = grid.querySelectorAll('[data-report-status]');
        let visibleCount = 0;

        items.forEach((item) => {
            const status = item.getAttribute('data-report-status') || '';
            const textContent = item.textContent.toLowerCase();
            const matchesStatus = activeStatus === 'all' || status === activeStatus;
            const matchesQuery = query === '' || textContent.includes(query);
            const show = matchesStatus && matchesQuery;

            item.classList.toggle('d-none', !show);
            if (show) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
        }
    };

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.getAttribute('data-report-filter') || 'all';
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
}

/**
 * Delegated click handler for interactive Support / Upvote buttons.
 */
function initDemoSupportButtons() {
    document.addEventListener('click', (event) => {
        const btn = event.target.closest('.cb-support-btn');
        if (!btn) {
            return;
        }

        const countEl = btn.querySelector('.support-count');
        if (!countEl) {
            return;
        }

        const currentCount = parseInt(countEl.textContent, 10) || 0;
        const isSupported = btn.classList.toggle('supported');
        countEl.textContent = String(isSupported ? currentCount + 1 : Math.max(0, currentCount - 1));
        btn.setAttribute('aria-pressed', isSupported ? 'true' : 'false');
    });
}

/**
 * Populate the Issue Detail Inspector Modal when a report card is inspected.
 */
function initIssueInspectorModal() {
    const modalEl = document.getElementById('issueDetailModal');
    if (!modalEl) {
        return;
    }

    const idEl = document.getElementById('issueDetailId');
    const categoryEl = document.getElementById('issueDetailCategory');
    const statusEl = document.getElementById('issueDetailStatus');
    const titleEl = document.getElementById('issueDetailTitle');
    const descEl = document.getElementById('issueDetailDesc');
    const locationEl = document.getElementById('issueDetailLocation');
    const reporterEl = document.getElementById('issueDetailReporter');
    const priorityEl = document.getElementById('issueDetailPriority');

    modalEl.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        if (!trigger) {
            return;
        }

        if (idEl) idEl.textContent = '#CB-' + (trigger.getAttribute('data-issue-id') || '100');
        if (categoryEl) categoryEl.textContent = trigger.getAttribute('data-issue-category') || 'Community';
        if (titleEl) titleEl.textContent = trigger.getAttribute('data-issue-title') || '';
        if (descEl) descEl.textContent = trigger.getAttribute('data-issue-desc') || '';
        if (locationEl) locationEl.textContent = trigger.getAttribute('data-issue-location') || '';
        if (reporterEl) reporterEl.textContent = trigger.getAttribute('data-issue-reporter') || '';
        if (priorityEl) priorityEl.textContent = trigger.getAttribute('data-issue-priority') || '';

        if (statusEl) {
            const statusClass = trigger.getAttribute('data-issue-status-class') || 'badge-status-open';
            const statusLabel = trigger.getAttribute('data-issue-status-label') || 'Open';
            statusEl.className = 'cb-badge-status ' + statusClass;
            statusEl.textContent = statusLabel;
        }
    });
}

/**
 * Manage Login / Register modal tab switching and interactive demo validation.
 */
function initAuthModal() {
    const modalEl = document.getElementById('authModal');
    if (!modalEl) {
        return;
    }

    const tabs = modalEl.querySelectorAll('[data-auth-switch]');
    const panes = modalEl.querySelectorAll('[data-auth-pane]');
    const feedback = document.getElementById('authFeedback');
    const loginForm = document.getElementById('demoLoginForm');
    const registerForm = document.getElementById('demoRegisterForm');

    const switchTab = (tabName) => {
        tabs.forEach((tab) => {
            tab.classList.toggle('active', tab.getAttribute('data-auth-switch') === tabName);
        });
        panes.forEach((pane) => {
            pane.classList.toggle('d-none', pane.getAttribute('data-auth-pane') !== tabName);
        });
        if (feedback) {
            feedback.classList.add('d-none');
        }
    };

    modalEl.addEventListener('show.bs.modal', (event) => {
        const trigger = event.relatedTarget;
        const requestedTab = trigger ? trigger.getAttribute('data-auth-tab') : null;
        if (requestedTab === 'login' || requestedTab === 'register') {
            switchTab(requestedTab);
        }
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            switchTab(tab.getAttribute('data-auth-switch'));
        });
    });

    const showFeedback = (variant, message) => {
        if (!feedback) return;
        feedback.className = 'alert alert-' + variant + ' mt-3 mb-0 rounded-3 small';
        feedback.textContent = message;
        feedback.classList.remove('d-none');
    };

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = (document.getElementById('loginEmail')?.value || '').trim();
            const pass = document.getElementById('loginPassword')?.value || '';

            if (!email || !email.includes('@') || pass.length < 4) {
                showFeedback('warning', 'Please enter a valid email address and password to preview sign-in.');
                return;
            }
            showFeedback('success', 'Interactive preview verified for ' + email + '. Connect auth/login.php with PDO users table for live sessions.');
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = (document.getElementById('regName')?.value || '').trim();
            const email = (document.getElementById('regEmail')?.value || '').trim();
            const role = document.getElementById('regRole')?.value || 'Student';
            const pass = document.getElementById('regPassword')?.value || '';

            if (!name || !email.includes('@') || pass.length < 8) {
                showFeedback('warning', 'Enter your full name, valid email, and an 8+ character password.');
                return;
            }
            showFeedback('success', 'Welcome, ' + name + ' (' + role + ')! Registration preview validated for auth/register.php.');
        });
    }
}

/**
 * Allow visitors to test submitting a demo report directly into the homepage feed.
 */
function initDemoReportForm() {
    const form = document.getElementById('demoReportForm');
    const grid = document.getElementById('demoReportsGrid');
    const feedback = document.getElementById('reportFeedback');
    const modalEl = document.getElementById('reportModal');

    if (!form || !grid) {
        return;
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const title = (document.getElementById('reportTitle')?.value || '').trim();
        const categoryRaw = document.getElementById('reportCategory')?.value || 'Infrastructure & Roads|fa-road';
        const priority = document.getElementById('reportPriority')?.value || 'medium';
        const location = (document.getElementById('reportLocation')?.value || '').trim();
        const role = document.getElementById('reportRole')?.value || 'Student';
        const desc = (document.getElementById('reportDesc')?.value || '').trim();

        if (!title || !location || !desc) {
            if (feedback) {
                feedback.className = 'alert alert-warning mt-3 mb-0 rounded-3 small';
                feedback.textContent = 'Please complete the title, location, and problem description.';
                feedback.classList.remove('d-none');
            }
            return;
        }

        const [categoryName, categoryIcon] = categoryRaw.split('|');
        const newId = Math.floor(105 + Math.random() * 890);

        const col = document.createElement('div');
        col.className = 'col-md-6 col-lg-4';
        col.setAttribute('data-report-status', 'open');

        const article = document.createElement('article');
        article.className = 'cb-card h-100 p-4 d-flex flex-column';

        // Top row
        const topRow = document.createElement('div');
        topRow.className = 'd-flex justify-content-between align-items-start gap-2 mb-3';

        const catBadge = document.createElement('span');
        catBadge.className = 'cb-category-pill';
        const catIconEl = document.createElement('i');
        catIconEl.className = 'fa-solid ' + (categoryIcon || 'fa-circle-exclamation') + ' text-teal';
        catBadge.appendChild(catIconEl);
        catBadge.appendChild(document.createTextNode(' ' + categoryName));

        const statusBadge = document.createElement('span');
        statusBadge.className = 'cb-badge-status badge-status-open';
        const statusIconEl = document.createElement('i');
        statusIconEl.className = 'fa-solid fa-circle-dot';
        statusBadge.appendChild(statusIconEl);
        statusBadge.appendChild(document.createTextNode(' Open'));

        topRow.appendChild(catBadge);
        topRow.appendChild(statusBadge);

        // Title & description
        const heading = document.createElement('h5');
        heading.className = 'fw-bold mb-2';
        heading.textContent = title;

        const para = document.createElement('p');
        para.className = 'text-secondary small mb-3 flex-grow-1 lh-lg';
        para.textContent = desc;

        // Location & Priority
        const metaRow = document.createElement('div');
        metaRow.className = 'd-flex flex-wrap justify-content-between align-items-center gap-2 small mb-3 pb-3 border-bottom';

        const locSpan = document.createElement('span');
        locSpan.className = 'text-secondary';
        const locIcon = document.createElement('i');
        locIcon.className = 'fa-solid fa-location-dot text-teal me-1';
        locSpan.appendChild(locIcon);
        locSpan.appendChild(document.createTextNode(location));

        const prioSpan = document.createElement('span');
        prioSpan.className = 'cb-priority-dot priority-' + priority;
        const prioIcon = document.createElement('i');
        prioIcon.className = 'fa-solid fa-flag me-1';
        prioSpan.appendChild(prioIcon);
        prioSpan.appendChild(document.createTextNode(priority.charAt(0).toUpperCase() + priority.slice(1)));

        metaRow.appendChild(locSpan);
        metaRow.appendChild(prioSpan);

        // Footer row
        const footerRow = document.createElement('div');
        footerRow.className = 'd-flex justify-content-between align-items-center gap-2';

        const reporterBox = document.createElement('div');
        reporterBox.className = 'small';
        const rName = document.createElement('div');
        rName.className = 'fw-semibold';
        rName.textContent = 'Demo Preview User';
        const rSub = document.createElement('div');
        rSub.className = 'text-secondary small';
        rSub.textContent = role + ' • Just now (Demo)';
        reporterBox.appendChild(rName);
        reporterBox.appendChild(rSub);

        const actionsBox = document.createElement('div');
        actionsBox.className = 'd-flex align-items-center gap-2';

        const inspectBtn = document.createElement('button');
        inspectBtn.type = 'button';
        inspectBtn.className = 'cb-inspect-btn';
        inspectBtn.setAttribute('data-bs-toggle', 'modal');
        inspectBtn.setAttribute('data-bs-target', '#issueDetailModal');
        inspectBtn.setAttribute('data-issue-id', String(newId));
        inspectBtn.setAttribute('data-issue-category', categoryName);
        inspectBtn.setAttribute('data-issue-title', title);
        inspectBtn.setAttribute('data-issue-desc', desc);
        inspectBtn.setAttribute('data-issue-location', location);
        inspectBtn.setAttribute('data-issue-reporter', 'Demo Preview User (' + role + ')');
        inspectBtn.setAttribute('data-issue-priority', priority.charAt(0).toUpperCase() + priority.slice(1));
        inspectBtn.setAttribute('data-issue-status-class', 'badge-status-open');
        inspectBtn.setAttribute('data-issue-status-label', 'Open');
        inspectBtn.textContent = 'Details';

        const supportBtn = document.createElement('button');
        supportBtn.type = 'button';
        supportBtn.className = 'cb-support-btn';
        supportBtn.setAttribute('aria-pressed', 'false');
        const thumbIcon = document.createElement('i');
        thumbIcon.className = 'fa-solid fa-thumbs-up me-1';
        const countSpan = document.createElement('span');
        countSpan.className = 'support-count';
        countSpan.textContent = '1';
        supportBtn.appendChild(thumbIcon);
        supportBtn.appendChild(countSpan);

        actionsBox.appendChild(inspectBtn);
        actionsBox.appendChild(supportBtn);

        footerRow.appendChild(reporterBox);
        footerRow.appendChild(actionsBox);

        article.appendChild(topRow);
        article.appendChild(heading);
        article.appendChild(para);
        article.appendChild(metaRow);
        article.appendChild(footerRow);
        col.appendChild(article);

        grid.prepend(col);
        form.reset();
        if (feedback) {
            feedback.classList.add('d-none');
        }

        if (modalEl && window.bootstrap) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        }

        const reportsSection = document.getElementById('recent-reports');
        if (reportsSection) {
            reportsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
}
