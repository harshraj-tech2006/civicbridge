<?php
/**
 * CivicBridge - Shared Helper Functions
 *
 * Reusable utility functions for output escaping, URL building,
 * status/priority formatting, session helpers, DB-aware data fetching,
 * and clearly labeled homepage demo data.
 */

if (!defined('APP_NAME')) {
    define('APP_NAME', 'CivicBridge');
}

if (!defined('APP_TAGLINE')) {
    define('APP_TAGLINE', 'Smart Community Problem Solving Platform');
}

if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', '/civicbridge');
}

/**
 * Start PHP session safely if one is not already active.
 */
function startSessionIfNeeded(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }
}

/**
 * Escape text safely for HTML output to prevent XSS attacks.
 *
 * @param mixed $value
 * @return string
 */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an application URL rooted at /civicbridge/.
 *
 * @param string $path Relative path such as 'assets/css/style.css'
 * @return string
 */
function baseUrl(string $path = ''): string
{
    $base = rtrim(APP_BASE_URL, '/');
    $cleanPath = ltrim($path, '/');

    return $cleanPath === '' ? $base . '/' : $base . '/' . $cleanPath;
}

/**
 * Check whether a user is currently authenticated.
 *
 * @return bool
 */
function isLoggedIn(): bool
{
    startSessionIfNeeded();
    return isset($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

/**
 * Return the currently logged-in user session array, or null.
 *
 * @return array|null
 */
function currentUser(): ?array
{
    return isLoggedIn() ? $_SESSION['user'] : null;
}

/**
 * Store a one-time flash message in the session.
 *
 * @param string $type    Bootstrap alert variant (success, danger, warning, info)
 * @param string $message Message text
 */
function setFlash(string $type, string $message): void
{
    startSessionIfNeeded();
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear the current flash message, if any.
 *
 * @return array|null
 */
function getFlash(): ?array
{
    startSessionIfNeeded();
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Map a report status slug to a readable label, badge class, and icon.
 *
 * @param string $status
 * @return array{label: string, class: string, icon: string, is_live: bool}
 */
function getStatusBadge(string $status): array
{
    $map = [
        'open' => [
            'label'   => 'Open',
            'class'   => 'badge-status-open',
            'icon'    => 'fa-circle-dot',
            'is_live' => true,
        ],
        'in_review' => [
            'label'   => 'In Review',
            'class'   => 'badge-status-review',
            'icon'    => 'fa-magnifying-glass',
            'is_live' => false,
        ],
        'in_progress' => [
            'label'   => 'In Progress',
            'class'   => 'badge-status-progress',
            'icon'    => 'fa-screwdriver-wrench',
            'is_live' => true,
        ],
        'resolved' => [
            'label'   => 'Resolved',
            'class'   => 'badge-status-resolved',
            'icon'    => 'fa-circle-check',
            'is_live' => false,
        ],
        'closed' => [
            'label'   => 'Closed',
            'class'   => 'badge-status-closed',
            'icon'    => 'fa-lock',
            'is_live' => false,
        ],
    ];

    return $map[$status] ?? [
        'label'   => ucfirst(str_replace('_', ' ', $status)),
        'class'   => 'badge-status-open',
        'icon'    => 'fa-circle-info',
        'is_live' => false,
    ];
}

/**
 * Map a report priority slug to a readable label and CSS class.
 *
 * @param string $priority
 * @return array{label: string, class: string}
 */
function getPriorityBadge(string $priority): array
{
    $map = [
        'low'    => ['label' => 'Low',      'class' => 'priority-low'],
        'medium' => ['label' => 'Medium',   'class' => 'priority-medium'],
        'high'   => ['label' => 'High',     'class' => 'priority-high'],
        'urgent' => ['label' => 'Urgent',   'class' => 'priority-urgent'],
    ];

    return $map[$priority] ?? ['label' => 'Medium', 'class' => 'priority-medium'];
}

/**
 * Convert a datetime string into a clean relative time label.
 *
 * @param string $datetime
 * @return string
 */
function formatTimeAgo(string $datetime): string
{
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return $datetime;
    }

    $diff = time() - $timestamp;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        $mins = (int) floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    }
    if ($diff < 86400) {
        $hours = (int) floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    }
    $days = (int) floor($diff / 86400);
    if ($days < 30) {
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    }

    return date('M j, Y', $timestamp);
}

/**
 * Fetch impact statistics from MySQL if available and populated,
 * otherwise return clearly labeled demo statistics.
 *
 * @param PDO|null $pdo
 * @return array{is_demo: bool, items: array<int, array<string, mixed>>}
 */
function getImpactMetrics(?PDO $pdo): array
{
    if ($pdo instanceof PDO) {
        try {
            $totalReports = (int) $pdo->query('SELECT COUNT(*) FROM reports')->fetchColumn();
            if ($totalReports > 0) {
                $resolvedCount = (int) $pdo->query("SELECT COUNT(*) FROM reports WHERE status IN ('resolved', 'closed')")->fetchColumn();
                $volunteerCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('volunteer', 'staff') AND is_active = 1")->fetchColumn();
                $areaCount = (int) $pdo->query("SELECT COUNT(DISTINCT location) FROM reports")->fetchColumn();

                return [
                    'is_demo' => false,
                    'items'   => [
                        [
                            'label'  => 'Reports Submitted',
                            'value'  => $totalReports,
                            'suffix' => '+',
                            'icon'   => 'fa-file-circle-plus',
                            'accent' => 'blue',
                            'tag'    => 'Live DB',
                        ],
                        [
                            'label'  => 'Problems Resolved',
                            'value'  => $resolvedCount,
                            'suffix' => '',
                            'icon'   => 'fa-circle-check',
                            'accent' => 'teal',
                            'tag'    => 'Live DB',
                        ],
                        [
                            'label'  => 'Active Volunteers',
                            'value'  => $volunteerCount,
                            'suffix' => '+',
                            'icon'   => 'fa-hands-holding-circle',
                            'accent' => 'indigo',
                            'tag'    => 'Live DB',
                        ],
                        [
                            'label'  => 'Communities Connected',
                            'value'  => max(1, $areaCount),
                            'suffix' => '+',
                            'icon'   => 'fa-network-wired',
                            'accent' => 'cyan',
                            'tag'    => 'Live DB',
                        ],
                    ],
                ];
            }
        } catch (PDOException $e) {
            error_log('CivicBridge Impact Query Fallback: ' . $e->getMessage());
        }
    }

    return [
        'is_demo' => true,
        'items'   => [
            [
                'label'  => 'Reports Submitted',
                'value'  => 1480,
                'suffix' => '+',
                'icon'   => 'fa-file-circle-plus',
                'accent' => 'blue',
                'tag'    => 'Demo Stat',
            ],
            [
                'label'  => 'Problems Resolved',
                'value'  => 1240,
                'suffix' => '+',
                'icon'   => 'fa-circle-check',
                'accent' => 'teal',
                'tag'    => 'Demo Stat',
            ],
            [
                'label'  => 'Active Volunteers',
                'value'  => 620,
                'suffix' => '+',
                'icon'   => 'fa-hands-holding-circle',
                'accent' => 'indigo',
                'tag'    => 'Demo Stat',
            ],
            [
                'label'  => 'Communities Connected',
                'value'  => 38,
                'suffix' => '+',
                'icon'   => 'fa-network-wired',
                'accent' => 'cyan',
                'tag'    => 'Demo Stat',
            ],
        ],
    ];
}

/**
 * Fetch recent reports from MySQL if available and populated,
 * otherwise return clearly marked demo data.
 *
 * @param PDO|null $pdo
 * @return array{is_demo: bool, reports: array<int, array<string, mixed>>}
 */
function getHomepageReports(?PDO $pdo): array
{
    if ($pdo instanceof PDO) {
        try {
            $sql = "
                SELECT
                    r.id,
                    r.title,
                    r.description,
                    r.location,
                    r.priority,
                    r.status,
                    r.created_at,
                    c.name AS category,
                    COALESCE(c.icon, 'fa-circle-exclamation') AS category_icon,
                    u.full_name AS reporter_name,
                    u.role AS reporter_role,
                    (SELECT COUNT(*) FROM supports s WHERE s.report_id = r.id) AS supports,
                    (SELECT COUNT(*) FROM comments cm WHERE cm.report_id = r.id) AS comments
                FROM reports r
                INNER JOIN categories c ON c.id = r.category_id
                INNER JOIN users u ON u.id = r.user_id
                ORDER BY r.created_at DESC
                LIMIT 6
            ";
            $rows = $pdo->query($sql)->fetchAll();

            if (!empty($rows)) {
                $formatted = [];
                foreach ($rows as $row) {
                    $formatted[] = [
                        'id'            => (int) $row['id'],
                        'title'         => $row['title'],
                        'description'   => $row['description'],
                        'category'      => $row['category'],
                        'category_icon' => $row['category_icon'],
                        'location'      => $row['location'],
                        'status'        => $row['status'],
                        'priority'      => $row['priority'],
                        'reporter_name' => $row['reporter_name'],
                        'reporter_role' => ucfirst($row['reporter_role']),
                        'supports'      => (int) $row['supports'],
                        'comments'      => (int) $row['comments'],
                        'time_label'    => formatTimeAgo((string) $row['created_at']),
                    ];
                }

                return [
                    'is_demo' => false,
                    'reports' => $formatted,
                ];
            }
        } catch (PDOException $e) {
            error_log('CivicBridge Reports Query Fallback: ' . $e->getMessage());
        }
    }

    return [
        'is_demo' => true,
        'reports' => getDemoReports(),
    ];
}

/**
 * Clearly marked DEMO DATA for the homepage Recent Reports preview.
 * Used automatically whenever the database has no live records yet.
 *
 * @return array<int, array<string, mixed>>
 */
function getDemoReports(): array
{
    return [
        [
            'id'            => 104,
            'title'         => 'Broken Streetlights Along North Campus Walkway',
            'description'   => 'Three consecutive LED lampposts near the Science Block pathway have been out since Tuesday, reducing visibility for evening lab sessions.',
            'category'      => 'Campus & Public Safety',
            'category_icon' => 'fa-shield-halved',
            'location'      => 'North Campus Walkway, Block C',
            'status'        => 'in_progress',
            'priority'      => 'high',
            'reporter_name' => 'Aarav Mehta',
            'reporter_role' => 'Student',
            'supports'      => 48,
            'comments'      => 11,
            'time_label'    => 'Demo • 3 hours ago',
        ],
        [
            'id'            => 103,
            'title'         => 'Leaking Drinking Water Dispenser on 2nd Floor',
            'description'   => 'The chilled water unit outside Lecture Hall 204 was leaking continuously, creating slippery corridor tiles and water wastage.',
            'category'      => 'Water & Sanitation',
            'category_icon' => 'fa-droplet',
            'location'      => 'Academic Wing, Floor 2',
            'status'        => 'resolved',
            'priority'      => 'medium',
            'reporter_name' => 'Priya Nair',
            'reporter_role' => 'Teacher',
            'supports'      => 34,
            'comments'      => 7,
            'time_label'    => 'Demo • 1 day ago',
        ],
        [
            'id'            => 102,
            'title'         => 'Overflowing Waste Bins Near Main Bus Shelter',
            'description'   => 'Morning commuter rush has filled both general and recycling bins beyond capacity. Needs a dedicated midday clearance route.',
            'category'      => 'Cleanliness & Waste',
            'category_icon' => 'fa-leaf',
            'location'      => 'East Gate Bus Stop',
            'status'        => 'open',
            'priority'      => 'medium',
            'reporter_name' => 'Rohan Kulkarni',
            'reporter_role' => 'Citizen',
            'supports'      => 29,
            'comments'      => 5,
            'time_label'    => 'Demo • 2 days ago',
        ],
        [
            'id'            => 101,
            'title'         => 'Wheelchair Ramp Surface Damaged Near Library Entrance',
            'description'   => 'Loose anti-slip tiles at the bottom edge of the library ramp create an accessibility barrier for wheelchair users and carts.',
            'category'      => 'Accessibility & Transport',
            'category_icon' => 'fa-universal-access',
            'location'      => 'Central Library Main Gate',
            'status'        => 'in_review',
            'priority'      => 'urgent',
            'reporter_name' => 'Elena Thomas',
            'reporter_role' => 'Volunteer',
            'supports'      => 63,
            'comments'      => 14,
            'time_label'    => 'Demo • 3 days ago',
        ],
        [
            'id'            => 100,
            'title'         => 'Intermittent Wi-Fi Coverage in Seminar Room B',
            'description'   => 'Students experience frequent disconnects during hybrid workshops and digital assessments when more than 25 devices connect.',
            'category'      => 'Digital & Classroom Tech',
            'category_icon' => 'fa-laptop-code',
            'location'      => 'Innovation Center, Room B',
            'status'        => 'in_progress',
            'priority'      => 'medium',
            'reporter_name' => 'Vikram Joshi',
            'reporter_role' => 'College Staff',
            'supports'      => 22,
            'comments'      => 6,
            'time_label'    => 'Demo • 4 days ago',
        ],
        [
            'id'            => 99,
            'title'         => 'Deep Pothole Forming at Community Park Side Road',
            'description'   => 'Recent rain widened a pothole near the crosswalk, posing a hazard for cyclists, pedestrians, and morning school shuttles.',
            'category'      => 'Infrastructure & Roads',
            'category_icon' => 'fa-road',
            'location'      => 'Oakwood Avenue Crosswalk',
            'status'        => 'open',
            'priority'      => 'high',
            'reporter_name' => 'Sana Siddiqui',
            'reporter_role' => 'Citizen',
            'supports'      => 41,
            'comments'      => 9,
            'time_label'    => 'Demo • 5 days ago',
        ],
    ];
}

/**
 * Return structured metadata for CivicBridge user roles shown on the homepage.
 *
 * @return array<int, array<string, mixed>>
 */
function getCommunityRoles(): array
{
    return [
        [
            'role'        => 'Students',
            'badge'       => 'Campus Voices',
            'icon'        => 'fa-graduation-cap',
            'accent'      => 'blue',
            'summary'     => 'Spot campus infrastructure, lab, hostel, or safety issues and rally peer support.',
            'permissions' => [
                'Submit geo-tagged problem reports',
                'Upvote urgent campus issues',
                'Join volunteer cleanup & repair drives',
            ],
        ],
        [
            'role'        => 'Teachers',
            'badge'       => 'Academic Mentors',
            'icon'        => 'fa-chalkboard-user',
            'accent'      => 'teal',
            'summary'     => 'Highlight classroom facility needs and mentor student-led civic innovation projects.',
            'permissions' => [
                'Flag classroom & lab resource gaps',
                'Endorse verified student reports',
                'Guide collaborative service initiatives',
            ],
        ],
        [
            'role'        => 'College Staff',
            'badge'       => 'Operations & Maintenance',
            'icon'        => 'fa-helmet-safety',
            'accent'      => 'navy',
            'summary'     => 'Coordinate maintenance teams, post official updates, and close resolved tickets.',
            'permissions' => [
                'Update issue status & priority',
                'Post official resolution timelines',
                'Coordinate department dispatch',
            ],
        ],
        [
            'role'        => 'Volunteers',
            'badge'       => 'Action Squads',
            'icon'        => 'fa-hands-holding-circle',
            'accent'      => 'emerald',
            'summary'     => 'Turn community reports into organized weekend action, awareness, and local fixes.',
            'permissions' => [
                'Claim community action tasks',
                'Organize local drives & events',
                'Document before-and-after impact',
            ],
        ],
        [
            'role'        => 'Citizens',
            'badge'       => 'Neighborhood Partners',
            'icon'        => 'fa-people-roof',
            'accent'      => 'indigo',
            'summary'     => 'Report neighborhood concerns—from drainage to street safety—and track real outcomes.',
            'permissions' => [
                'Report local neighborhood problems',
                'Collaborate with campus & civic teams',
                'Track transparent resolution progress',
            ],
        ],
    ];
}
