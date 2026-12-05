<?php
/**
 * CivicBridge - Shared Page Footer, Interactive Modals & Scripts
 */
?>

<!-- ========================================================================
     Auth Modal (Interactive Login & Register Preview for auth/ Modules)
     ======================================================================== -->
<div class="modal fade cb-modal" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content cb-modal-content">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="cb-modal-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="authModalLabel">CivicBridge Portal</h5>
                        <div class="small text-secondary">Role-based campus &amp; community access</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-2">
                <!-- Tab Switcher -->
                <div class="cb-modal-tabs mb-4" role="tablist">
                    <button type="button" class="cb-modal-tab active" data-auth-switch="login">Login</button>
                    <button type="button" class="cb-modal-tab" data-auth-switch="register">Register</button>
                </div>

                <!-- Login Form (Interactive Preview) -->
                <form id="demoLoginForm" class="cb-auth-pane" data-auth-pane="login" novalidate>
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label small fw-semibold">Institutional or Personal Email</label>
                        <input type="email" class="form-control cb-input" id="loginEmail" placeholder="name@college.edu" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label small fw-semibold">Password</label>
                        <input type="password" class="form-control cb-input" id="loginPassword" placeholder="Enter password" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3 small">
                        <span class="text-secondary">
                            Target backend: <code>auth/login.php</code>
                        </span>
                        <span class="cb-demo-tag">Interactive Preview</span>
                    </div>
                    <button type="submit" class="btn btn-cb-primary w-100 py-2">
                        <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Sign In to Preview
                    </button>
                </form>

                <!-- Register Form (Interactive Preview) -->
                <form id="demoRegisterForm" class="cb-auth-pane d-none" data-auth-pane="register" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="regName" class="form-label small fw-semibold">Full Name</label>
                            <input type="text" class="form-control cb-input" id="regName" placeholder="e.g., Aarav Mehta" required>
                        </div>
                        <div class="col-md-6">
                            <label for="regEmail" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control cb-input" id="regEmail" placeholder="you@campus.edu" required>
                        </div>
                        <div class="col-md-6">
                            <label for="regRole" class="form-label small fw-semibold">Community Role</label>
                            <select class="form-select cb-input" id="regRole">
                                <option value="Student">Student</option>
                                <option value="Teacher">Teacher</option>
                                <option value="College Staff">College Staff</option>
                                <option value="Volunteer">Volunteer</option>
                                <option value="Citizen">Citizen</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="regPassword" class="form-label small fw-semibold">Create Password</label>
                            <input type="password" class="form-control cb-input" id="regPassword" placeholder="Minimum 8 characters" minlength="8" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center my-3 small">
                        <span class="text-secondary">
                            Target backend: <code>auth/register.php</code>
                        </span>
                        <span class="cb-demo-tag">Interactive Preview</span>
                    </div>
                    <button type="submit" class="btn btn-cb-primary w-100 py-2">
                        <i class="fa-solid fa-user-plus me-2"></i>Create Preview Account
                    </button>
                </form>

                <div id="authFeedback" class="alert mt-3 mb-0 d-none rounded-3 small" role="status"></div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================
     Quick Report Modal (Interactive Demo Submission to Live Feed)
     ======================================================================== -->
<div class="modal fade cb-modal" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content cb-modal-content">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="cb-modal-badge cb-modal-badge-teal">
                        <i class="fa-solid fa-bullhorn"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="reportModalLabel">Report a Community Problem</h5>
                        <div class="small text-secondary">Preview how issues are structured and added to the live feed</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <form id="demoReportForm" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="reportTitle" class="form-label small fw-semibold">Issue Title</label>
                            <input type="text" class="form-control cb-input" id="reportTitle" placeholder="e.g., Broken handrail on Engineering Block staircase" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reportCategory" class="form-label small fw-semibold">Category</label>
                            <select class="form-select cb-input" id="reportCategory">
                                <option value="Infrastructure &amp; Roads|fa-road">Infrastructure &amp; Roads</option>
                                <option value="Water &amp; Sanitation|fa-droplet">Water &amp; Sanitation</option>
                                <option value="Campus &amp; Public Safety|fa-shield-halved">Campus &amp; Public Safety</option>
                                <option value="Cleanliness &amp; Waste|fa-leaf">Cleanliness &amp; Waste</option>
                                <option value="Digital &amp; Classroom Tech|fa-laptop-code">Digital &amp; Classroom Tech</option>
                                <option value="Accessibility &amp; Transport|fa-universal-access">Accessibility &amp; Transport</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="reportPriority" class="form-label small fw-semibold">Priority Level</label>
                            <select class="form-select cb-input" id="reportPriority">
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="reportLocation" class="form-label small fw-semibold">Location / Landmark</label>
                            <input type="text" class="form-control cb-input" id="reportLocation" placeholder="e.g., Block B Ground Corridor" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reportRole" class="form-label small fw-semibold">Your Role</label>
                            <select class="form-select cb-input" id="reportRole">
                                <option value="Student">Student</option>
                                <option value="Teacher">Teacher</option>
                                <option value="College Staff">College Staff</option>
                                <option value="Volunteer">Volunteer</option>
                                <option value="Citizen">Citizen</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="reportDesc" class="form-label small fw-semibold">Problem Description</label>
                            <textarea class="form-control cb-input" id="reportDesc" rows="3" placeholder="Describe the issue clearly so maintenance or volunteer teams can act quickly..." required></textarea>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-2 border-top">
                        <span class="small text-secondary">
                            <i class="fa-solid fa-database me-1 text-teal"></i>
                            Demo mode appends directly to the feed below (<code>reports/create.php</code> ready)
                        </span>
                        <button type="submit" class="btn btn-cb-primary px-4">
                            <i class="fa-solid fa-paper-plane me-2"></i>Publish Demo Report
                        </button>
                    </div>
                </form>
                <div id="reportFeedback" class="alert mt-3 mb-0 d-none rounded-3 small" role="status"></div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================
     Issue Detail Inspector Modal
     ======================================================================== -->
<div class="modal fade cb-modal" id="issueDetailModal" tabindex="-1" aria-labelledby="issueDetailTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content cb-modal-content">
            <div class="modal-header border-0 pb-1">
                <span class="cb-demo-tag" id="issueDetailCategory">Category</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="small font-monospace text-secondary" id="issueDetailId">#CB-104</span>
                    <span class="cb-badge-status badge-status-open" id="issueDetailStatus">Open</span>
                </div>
                <h5 class="fw-bold mb-2" id="issueDetailTitle">Issue Title</h5>
                <p class="text-secondary small lh-lg mb-3" id="issueDetailDesc">Issue description...</p>

                <div class="cb-detail-meta p-3 rounded-3 mb-3 small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary"><i class="fa-solid fa-location-dot text-teal me-2"></i>Location</span>
                        <span class="fw-semibold" id="issueDetailLocation">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary"><i class="fa-solid fa-user text-primary me-2"></i>Reported By</span>
                        <span class="fw-semibold" id="issueDetailReporter">-</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary"><i class="fa-solid fa-flag text-warning me-2"></i>Priority</span>
                        <span class="fw-semibold" id="issueDetailPriority">-</span>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-cb-ghost btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-cb-primary btn-sm" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <i class="fa-solid fa-plus me-1"></i> Submit Similar Issue
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================
     Premium Footer
     ======================================================================== -->
<footer class="cb-footer mt-auto" id="contact">
    <div class="container py-5">
        <div class="row g-4 pb-4">
            <!-- Brand Summary & Socials -->
            <div class="col-lg-4 col-md-6">
                <a href="<?= e(baseUrl('index.php#top')) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
                    <img src="<?= e(baseUrl('assets/images/civicbridge-logo.svg')) ?>" alt="CivicBridge Logo" width="38" height="38">
                    <div>
                        <div class="fw-bold fs-5 text-white">Civic<span class="text-teal-light">Bridge</span></div>
                        <div class="small text-white-50">Smart Community Problem Solving Platform</div>
                    </div>
                </a>
                <p class="cb-footer-desc small mb-4">
                    A unified civic-tech workspace empowering students, teachers, college staff, volunteers, and citizens to identify local issues and drive verifiable solutions together.
                </p>
                <div class="d-flex align-items-center gap-2" aria-label="Social Links">
                    <a href="https://github.com/" target="_blank" rel="noopener noreferrer" class="cb-social-btn" aria-label="GitHub Repository">
                        <i class="fa-brands fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="cb-social-btn" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    <a href="https://x.com/" target="_blank" rel="noopener noreferrer" class="cb-social-btn" aria-label="X / Twitter">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                    <a href="mailto:contact@civicbridge.org" class="cb-social-btn" aria-label="Email CivicBridge">
                        <i class="fa-regular fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Organized Platform Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="cb-footer-heading">Platform</h6>
                <ul class="list-unstyled cb-footer-links small">
                    <li><a href="<?= e(baseUrl('index.php#top')) ?>">Home</a></li>
                    <li><a href="<?= e(baseUrl('index.php#impact')) ?>">Impact Metrics</a></li>
                    <li><a href="<?= e(baseUrl('index.php#how-it-works')) ?>">How It Works</a></li>
                    <li><a href="<?= e(baseUrl('index.php#recent-reports')) ?>">Explore Reports</a></li>
                    <li><a href="<?= e(baseUrl('index.php#roles')) ?>">User Categories</a></li>
                </ul>
            </div>

            <!-- Architecture & Access -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="cb-footer-heading">Architecture</h6>
                <ul class="list-unstyled cb-footer-links small">
                    <li><a href="#authModal" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-tab="login"><i class="fa-regular fa-folder-open me-2 text-teal-light"></i><code>auth/</code> User Access</a></li>
                    <li><a href="#reportModal" data-bs-toggle="modal" data-bs-target="#reportModal"><i class="fa-regular fa-folder-open me-2 text-teal-light"></i><code>reports/</code> Issue Engine</a></li>
                    <li><a href="<?= e(baseUrl('index.php#impact')) ?>"><i class="fa-regular fa-folder-open me-2 text-teal-light"></i><code>dashboard/</code> Analytics</a></li>
                    <li><a href="<?= e(baseUrl('index.php#roles')) ?>"><i class="fa-regular fa-folder-open me-2 text-teal-light"></i><code>profile/</code> Member Roles</a></li>
                    <li><a href="<?= e(baseUrl('README.md')) ?>"><i class="fa-regular fa-file-lines me-2 text-teal-light"></i><code>README.md</code> Setup Guide</a></li>
                </ul>
            </div>

            <!-- Contact Info Placeholder -->
            <div class="col-lg-3 col-md-6">
                <h6 class="cb-footer-heading">Contact &amp; Support</h6>
                <ul class="list-unstyled cb-footer-contact small mb-3">
                    <li>
                        <i class="fa-regular fa-envelope text-teal-light"></i>
                        <a href="mailto:contact@civicbridge.org">contact@civicbridge.org</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-location-dot text-teal-light"></i>
                        <span>Campus Civic Innovation Hub, Block A</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone text-teal-light"></i>
                        <span>+91 (000) 245-8900 (Demo Helpline)</span>
                    </li>
                </ul>
                <div class="cb-footer-status">
                    <span class="cb-pulse-dot"></span>
                    <span>XAMPP Core PHP + PDO Ready</span>
                </div>
            </div>
        </div>

        <div class="cb-footer-bottom pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
            <div>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. Built with Core PHP, PDO, Bootstrap 5 &amp; Vanilla JS.</div>
            <div>Designed for National-Level Civic Tech Innovation.</div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle via CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- CivicBridge Animations & Core JavaScript -->
<script src="<?= e(baseUrl('assets/js/animations.js')) ?>"></script>
<script src="<?= e(baseUrl('assets/js/main.js')) ?>"></script>
</body>
</html>
