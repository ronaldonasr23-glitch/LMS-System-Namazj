# LMS System - Namazj Aura

Welcome to the **LMS System - Namazj Aura** repository. This is a WordPress-based Learning Management System (LMS) custom-built for Namazj Aura. It leverages **Tutor LMS**, **WooCommerce**, and **Elementor Pro**, along with custom plugins and themes to deliver a premium, responsive learning platform.

---

## 🛠️ Tech Stack & Key Components

This project is built using a modern WordPress architecture with custom extensions:

### 1. Core LMS & E-Commerce
*   **Tutor LMS Pro**: Powers the core learning functionality, including course creation, lessons, quizzes, and student management.
*   **WooCommerce & WooCommerce Subscriptions**: Handles course sales, subscription-based access, and checkout processes.
*   **Nomod for WooCommerce (`nomod-for-woocommerce`)**: Custom integration of the Nomod Payment Gateway to process secure credit card payments, optimized for Middle East and GCC region transactions.

### 2. Design & Page Builder
*   **Elementor & Elementor Pro**: Visual drag-and-drop page builder for layouts.
*   **Edumoon Theme**: An Education LMS WordPress Theme by Themesvila, serving as the base styling.
*   **Namazj Elementor Widgets (`namazj-elementor-widgets`)**: A custom-developed plugin providing **22 bespoke Elementor widgets** for consistent and responsive UI design across the site. Key widgets include:
    *   `Bento Grid` & `Glass Grid` widgets
    *   `Glass Hero` & `Modern Hero` widgets
    *   `Blogs Carousel` & `Course Archive` widgets
    *   `Performance Stats` & `Planner` widgets
    *   `Specialties Fan` & `Services Glass` widgets
    *   Custom headers, footers, and templates for single course page overrides.

---

## 📂 Repository Structure

Key directories and files in this repository:

```bash
├── wp-content/
│   ├── plugins/
│   │   ├── namazj-elementor-widgets/    # Custom Elementor widgets and layout overrides
│   │   ├── nomod-for-woocommerce/       # Nomod Payment Gateway integration for WooCommerce
│   │   ├── tutor/ & tutor-pro/          # LMS engine (Free and Pro)
│   │   └── woocommerce/                 # E-commerce backend
│   └── themes/
│       └── edumoon/                     # Primary LMS Education Theme
│
├── migration_exports/                   # WordPress XML data exports for backup/setup
├── migrate_users.php                    # Local migration helper script for users
├── migrate_enrollments.php              # Local migration helper script for student course enrollments
├── check_enrollments.php                # Tool for checking enrollment status and database validation
├── update_css.php / update_inline_css.php # Custom scripts for style compilation/updates
└── wp-config.php                        # WordPress configuration file
```

---

## 🔄 Local Migration & Setup Utilities

The repository contains custom utility scripts to migrate or sync data from a local environment (`namazjlocal`) to the active development site (`namazjaura`):

1.  **User Migration (`migrate_users.php`)**
    *   Migrates all non-administrator users (students/instructors) from the source DB (`namazjlocal`) to the target DB (`namazjaura`).
    *   Resolves duplicates and prevents conflicts.
    *   *Usage*: Run by visiting `http://namazjaura.test/migrate_users.php` in your browser.

2.  **Enrollments Migration (`migrate_enrollments.php`)**
    *   Maps users by email address between source and destination databases.
    *   Copies course enrollments (`tutor_enrolled` posts and related postmeta).
    *   Syncs user progress metadata (lessons completed, course completion stats).
    *   *Usage*: Run by visiting `http://namazjaura.test/migrate_enrollments.php` in your browser.

> [!WARNING]
> **Security Notice**: These utility scripts do not have strict access controls. **Always delete or rename these files (`migrate_users.php`, `migrate_enrollments.php`, etc.) when deploying to a public production environment.**

---

## 🚀 How to Add This Repository via GitHub Desktop

Follow these steps to track your local project directory and push it to GitHub using GitHub Desktop:

### Step 1: Open/Create the Repository in GitHub Desktop
1.  Launch **GitHub Desktop**.
2.  Click **File** in the top menu and select **Add Local Repository...** (or press `Ctrl + O`).
3.  Click **Choose...** and select your local project folder:
    `C:\laragon\www\namazjaura`
4.  Click **Add Repository**.
    *   *Note: If GitHub Desktop warns you that a repository does not exist at this path, click the link to **create a repository** at this path first, then fill in the repository details.*

### Step 2: Set the Remote Repository URL
If the remote repository link is not already set in GitHub Desktop:
1.  Go to the top menu and select **Repository** -> **Repository Settings...**
2.  In the **Primary remote repository (origin)** field, paste the repository URL:
    `https://github.com/ronaldonasr23-glitch/LMS-System-Namazj.git`
3.  Click **Save**.

### Step 3: Commit the New README
1.  In the left sidebar of GitHub Desktop, you should see the newly created `README.md` file listed under **Changes**.
2.  At the bottom of the left sidebar, type a summary for your commit:
    *   *Summary*: `Add README.md`
    *   *Description*: `Document project details, custom plugins, and setup instructions.`
3.  Click the blue **Commit to main** (or `master`) button.

### Step 4: Publish/Push to GitHub
1.  Click the **Push origin** button in the top bar (or select **Repository** -> **Push** from the menu).
2.  If prompted for credentials, log in with your GitHub account.

---

## ⚙️ Development Environment

*   **Local URL**: `http://namazjaura.test/`
*   **Web Server**: Apache/Nginx (Laragon Recommended)
*   **PHP Version**: `7.4` or higher (compatible up to PHP 8.1/8.2 as supported by Tutor LMS and Elementor)
*   **Database**: MySQL/MariaDB (`namazjaura`)
