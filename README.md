# CivicBridge – Smart Community Problem Solving Platform

**CivicBridge** is a collaborative web platform built with **Core PHP**, **MySQL/MariaDB (PDO)**, **HTML5**, **CSS3**, **Bootstrap 5**, and **Vanilla JavaScript** for Windows **XAMPP**. It empowers students, teachers, college staff, volunteers, and citizens to report real-world campus and neighborhood problems and work together toward transparent solutions.

---

## Folder Structure

```text
civicbridge/
├── assets/
│   ├── css/
│   │   ├── style.css              # Design system (Deep Navy, Blue & Teal + Dark Mode)
│   │   └── animations.css         # Keyframes, scroll reveals & reduced-motion support
│   ├── js/
│   │   ├── animations.js          # IntersectionObserver scroll reveal & animated counters
│   │   └── main.js                # Theme toggle, filtering, modals & demo interactions
│   └── images/
│       └── civicbridge-logo.svg   # CivicBridge SVG brand mark
├── config/
│   └── database.php               # PDO database connection (utf8mb4)
├── includes/
│   ├── header.php                 # Shared HTML head, CDN assets, navbar
│   ├── navbar.php                 # Responsive top navigation bar
│   ├── footer.php                 # Shared footer, modal, JS scripts
│   └── functions.php              # Escaping, URL, badge, and demo data helpers
├── auth/                          # Module directory for login & registration
├── dashboard/                     # Module directory for role-based dashboards
├── reports/                       # Module directory for submitting & viewing reports
├── profile/                       # Module directory for user profiles
├── database.sql                   # MySQL/MariaDB schema & starter categories
├── index.php                      # Responsive homepage with demo report preview
└── README.md                      # Setup and project documentation
```

---

## Technology Stack

- **Backend:** Core PHP (no frameworks, no Composer)
- **Database:** MySQL / MariaDB via PHP **PDO** (`utf8mb4`)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, Bootstrap 5 (CDN), Font Awesome 6 (CDN)
- **Local Server:** Windows XAMPP (`http://localhost/civicbridge/`)

---

## Setup Instructions (Windows XAMPP)

### 1. Copy the Project into XAMPP `htdocs`
1. Copy the entire `civicbridge` folder into your XAMPP `htdocs` directory (typically `C:\xampp\htdocs\civicbridge`).
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.

### 2. Import `database.sql` in phpMyAdmin
1. Open your browser and go to `http://localhost/phpmyadmin/`.
2. Click the **Import** tab at the top (or create a database named `civicbridge` first, then select it).
3. Click **Choose File** and select `database.sql` from `C:\xampp\htdocs\civicbridge\database.sql`.
4. Scroll down and click **Import** (or **Go**).
   - This creates the `civicbridge` database and the tables: `users`, `categories`, `reports`, `comments`, `supports`, and `notifications`, along with starter categories.

### 3. Verify Database Credentials
`config/database.php` is pre-configured for default Windows XAMPP settings:
- **Host:** `localhost`
- **Database:** `civicbridge`
- **Username:** `root`
- **Password:** *(empty)*

### 4. Open the Website
Visit **`http://localhost/civicbridge/`** in your web browser.

---

## Security & Code Practices Included
- Output escaping via `e()` (`htmlspecialchars` with `ENT_QUOTES | ENT_SUBSTITUTE`, UTF-8)
- PDO configured with `ERRMODE_EXCEPTION`, `DEFAULT_FETCH_MODE => FETCH_ASSOC`, and `EMULATE_PREPARES => false`
- Separation of presentation (`includes/`, `assets/`) and configuration (`config/`)
- Clearly marked demo data on the homepage until live reports are created
