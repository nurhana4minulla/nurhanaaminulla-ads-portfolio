<?php

$dbFile = __DIR__ . '/portfolio.db';

function portfolioPdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . __DIR__ . '/portfolio.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS portfolio (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                field TEXT NOT NULL UNIQUE,
                value TEXT NOT NULL
            )
        ");

        $defaultData = [
            'name' => 'Nurhana C. Aminulla',
            'title' => 'BS Computer Science Student',
            'intro' => 'Detail-oriented computer science student passionate about web development, software development, database design, and IT support. I enjoy building practical solutions and learning new technologies.',
            'about' => 'Motivated Bachelor of Science in Computer Science student with a strong interest in web development, software development, database management, and IT support. I enjoy learning new technologies, solving real-world problems, and creating digital experiences that are both functional and user-friendly.',
            'location' => 'Zamboanga City, Philippines',
            'phone' => '+63 956 1881 077',
            'email' => 'ae202401727@wmsu.edu.ph',
            'linkedin' => 'https://www.linkedin.com/in/hanaaminulla996',
            'github' => 'https://github.com/nurhana4minulla',
            'skills' => 'C++, PHP, SQL, JavaScript, HTML & CSS, Python, MySQL, Git/GitHub, Figma, UI/UX',
            'education' => 'Western Mindanao State University',
            'program' => 'Bachelor of Science in Computer Science',
            'education_location' => 'Zamboanga City, Philippines',
            'grad_date' => 'Expected Graduation: August 2028',
            'certification' => 'DevFest 2025 – Google Developer Groups',
            'footer' => '© 2026 Nurhana C. Aminulla',
        ];

        $insert = $pdo->prepare('INSERT OR IGNORE INTO portfolio (field, value) VALUES (:field, :value)');

        foreach ($defaultData as $field => $value) {
            $insert->execute([
                ':field' => $field,
                ':value' => $value,
            ]);
        }
    }

    return $pdo;
}

function getPortfolioData(): array
{
    $pdo = portfolioPdo();
    $rows = $pdo->query('SELECT field, value FROM portfolio')->fetchAll();
    $data = [];

    foreach ($rows as $row) {
        $data[$row['field']] = $row['value'];
    }

    return $data;
}

function savePortfolioData(array $data): void
{
    $pdo = portfolioPdo();
    $stmt = $pdo->prepare('UPDATE portfolio SET value = :value WHERE field = :field');

    foreach ($data as $field => $value) {
        if (in_array($field, ['name', 'title', 'intro', 'about', 'location', 'phone', 'email', 'linkedin', 'github', 'skills', 'education', 'program', 'education_location', 'grad_date', 'certification', 'footer'], true)) {
            $stmt->execute([
                ':field' => $field,
                ':value' => trim((string) $value),
            ]);
        }
    }
}
