<?php

// Change this password hash using password_hash('your_new_password', PASSWORD_DEFAULT)
define('ADMIN_PASSWORD_HASH', password_hash('hana2026', PASSWORD_DEFAULT));

function portfolioPdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . __DIR__ . '/portfolio.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        // 1. Profile / General Info Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS portfolio (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                field TEXT NOT NULL UNIQUE,
                value TEXT NOT NULL
            )
        ");

        // 2. Projects Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS projects (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                description TEXT NOT NULL,
                tech_stack TEXT NOT NULL,
                github_url TEXT NOT NULL
            )
        ");

        // 3. Experience Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS experiences (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                role TEXT NOT NULL,
                organization TEXT NOT NULL,
                period TEXT NOT NULL,
                description TEXT NOT NULL
            )
        ");

        // 4. Education Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS educations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                school TEXT NOT NULL,
                program TEXT NOT NULL,
                location TEXT NOT NULL,
                period TEXT NOT NULL
            )
        ");

        // 5. Certifications Table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS certifications (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                issuer TEXT NOT NULL,
                date_earned TEXT NOT NULL
            )
        ");

        // Seed Default Profile Data
        $defaultProfile = [
            'name'     => 'Nurhana C. Aminulla',
            'logo'     => 'HANA',
            'title'    => 'BS Computer Science Student',
            'intro'    => 'BSCS student crafting full-stack web and mobile systems. Focused on clean interfaces, relational databases, and practical software.',
            'about'    => 'I am a Bachelor of Science in Computer Science student at Western Mindanao State University. I bridge the gap between clean, intuitive user interfaces and robust, secure backend architectures—turning complex real-world workflows into reliable digital systems.',
            'location' => 'Zamboanga City, Philippines',
            'email'    => 'ae202401727@wmsu.edu.ph',
            'linkedin' => 'https://www.linkedin.com/in/hanaaminulla996',
            'github'   => 'https://github.com/nurhana4minulla',
            'skills'   => 'PHP, Kotlin, C++, JavaScript, Python, Java, SQL, HTML & CSS, MySQL, Firebase, SQLite, Git/GitHub, Figma, Android Studio, Postman',
            'footer'   => '© 2026 Nurhana C. Aminulla',
        ];

        $insertProfile = $pdo->prepare('INSERT OR IGNORE INTO portfolio (field, value) VALUES (:field, :value)');
        foreach ($defaultProfile as $field => $value) {
            $insertProfile->execute([':field' => $field, ':value' => $value]);
        }

        // Seed Default Projects
        if ((int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn() === 0) {
            $defaultProjects = [
                [
                    'Student Admission System',
                    'Web-based admission platform streamlining student applications with real-time administrative notifications and automated email confirmations via PHPMailer.',
                    'PHP (OOP), MySQL, HTML/CSS',
                    'https://github.com/nurhana4minulla/StudentInformationAdmissionSystem'
                ],
                [
                    'Memoir App',
                    'Privacy-focused Android application merging a photo gallery with a personal diary. Migrated from local SQLite storage to cloud-based Firebase for real-time sync.',
                    'Kotlin, Firebase, Android Jetpack',
                    'https://github.com/nurhana4minulla/MemoirFinal'
                ],
                [
                    'CCS Inventory System',
                    'Centralized web interface for equipment lending featuring distinct portals for administrators and students with real-time asset tracking.',
                    'HTML/CSS, JavaScript',
                    'https://github.com/IsnajiInna/GROUP3'
                ],
            ];

            $insertProj = $pdo->prepare('INSERT INTO projects (title, description, tech_stack, github_url) VALUES (?, ?, ?, ?)');
            foreach ($defaultProjects as $proj) {
                $insertProj->execute($proj);
            }
        }

        // Seed Default Experience
        if ((int) $pdo->query('SELECT COUNT(*) FROM experiences')->fetchColumn() === 0) {
            $insertExp = $pdo->prepare('INSERT INTO experiences (role, organization, period, description) VALUES (?, ?, ?, ?)');
            $insertExp->execute([
                'Web Development Intern',
                'DTI-IX Regional Office (Finance & Administrative Office)',
                'Practicum / Internship',
                'Built the JO/COS Management System using PHP, MySQL, and JavaScript. Engineered transactional CRUD with soft deletes, XSS input sanitization, KPI analytics, CSV exports, and automated CS Form 212 (PDS) & Employment Certification PDF generation via FPDF/FPDI.'
            ]);
        }

        // Seed Default Education
        if ((int) $pdo->query('SELECT COUNT(*) FROM educations')->fetchColumn() === 0) {
            $insertEdu = $pdo->prepare('INSERT INTO educations (school, program, location, period) VALUES (?, ?, ?, ?)');
            $insertEdu->execute([
                'Western Mindanao State University',
                'Bachelor of Science in Computer Science',
                'Zamboanga City, Philippines',
                'Expected Graduation: August 2028'
            ]);
        }

        // Seed Default Certifications
        if ((int) $pdo->query('SELECT COUNT(*) FROM certifications')->fetchColumn() === 0) {
            $insertCert = $pdo->prepare('INSERT INTO certifications (title, issuer, date_earned) VALUES (?, ?, ?)');
            $insertCert->execute([
                'DevFest 2025',
                'Google Developer Groups',
                'November 2025'
            ]);
        }
    }

    return $pdo;
}

/* --- Profile Helpers --- */
function getPortfolioData(): array
{
    $rows = portfolioPdo()->query('SELECT field, value FROM portfolio')->fetchAll();
    $data = [];
    foreach ($rows as $row) {
        $data[$row['field']] = $row['value'];
    }
    return $data;
}

function savePortfolioData(array $data): void
{
    $allowed = ['name', 'logo', 'title', 'intro', 'about', 'location', 'email', 'linkedin', 'github', 'skills', 'footer'];
    $stmt = portfolioPdo()->prepare('UPDATE portfolio SET value = :value WHERE field = :field');
    foreach ($allowed as $field) {
        if (isset($data[$field])) {
            $stmt->execute([':field' => $field, ':value' => trim((string) $data[$field])]);
        }
    }
}

/* --- Projects Helpers --- */
function getProjects(): array
{
    return portfolioPdo()->query('SELECT * FROM projects ORDER BY id ASC')->fetchAll();
}

function addProject(string $title, string $description, string $tech, string $url): void
{
    $stmt = portfolioPdo()->prepare('INSERT INTO projects (title, description, tech_stack, github_url) VALUES (?, ?, ?, ?)');
    $stmt->execute([trim($title), trim($description), trim($tech), trim($url)]);
}

function deleteProject(int $id): void
{
    $stmt = portfolioPdo()->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->execute([$id]);
}

/* --- Experiences Helpers --- */
function getExperiences(): array
{
    return portfolioPdo()->query('SELECT * FROM experiences ORDER BY id DESC')->fetchAll();
}

function addExperience(string $role, string $org, string $period, string $description): void
{
    $stmt = portfolioPdo()->prepare('INSERT INTO experiences (role, organization, period, description) VALUES (?, ?, ?, ?)');
    $stmt->execute([trim($role), trim($org), trim($period), trim($description)]);
}

function deleteExperience(int $id): void
{
    $stmt = portfolioPdo()->prepare('DELETE FROM experiences WHERE id = ?');
    $stmt->execute([$id]);
}

/* --- Education Helpers --- */
function getEducations(): array
{
    return portfolioPdo()->query('SELECT * FROM educations ORDER BY id DESC')->fetchAll();
}

function addEducation(string $school, string $program, string $location, string $period): void
{
    $stmt = portfolioPdo()->prepare('INSERT INTO educations (school, program, location, period) VALUES (?, ?, ?, ?)');
    $stmt->execute([trim($school), trim($program), trim($location), trim($period)]);
}

function deleteEducation(int $id): void
{
    $stmt = portfolioPdo()->prepare('DELETE FROM educations WHERE id = ?');
    $stmt->execute([$id]);
}

/* --- Certifications Helpers --- */
function getCertifications(): array
{
    return portfolioPdo()->query('SELECT * FROM certifications ORDER BY id DESC')->fetchAll();
}

function addCertification(string $title, string $issuer, string $dateEarned): void
{
    $stmt = portfolioPdo()->prepare('INSERT INTO certifications (title, issuer, date_earned) VALUES (?, ?, ?)');
    $stmt->execute([trim($title), trim($issuer), trim($dateEarned)]);
}

function deleteCertification(int $id): void
{
    $stmt = portfolioPdo()->prepare('DELETE FROM certifications WHERE id = ?');
    $stmt->execute([$id]);
}

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}