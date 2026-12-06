<?php
require __DIR__ . '/db.php';

$data = getPortfolioData();
$skills = array_map('trim', explode(',', (string) ($data['skills'] ?? '')));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($data['name'] ?? 'Portfolio', ENT_QUOTES, 'UTF-8'); ?> | Portfolio</title>
    <meta name="description" content="Portfolio of <?php echo htmlspecialchars($data['name'] ?? 'Nurhana Aminulla', ENT_QUOTES, 'UTF-8'); ?>, a computer science student focused on web development and IT support.">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container nav-bar">
            <a href="#home" class="logo">HANA</a>
            <nav class="nav-links">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#education">Education</a>
                <a href="#contact">Contact</a>
                <a href="admin.php">Edit Profile</a>
            </nav>
        </div>
    </header>

    <main id="home">
        <section class="container intro">
            <div class="intro-text">
                <p class="small-title">HELLO, I AM</p>
                <h1><?php echo htmlspecialchars($data['name'] ?? 'Nurhana C. Aminulla', ENT_QUOTES, 'UTF-8'); ?></h1>
                <h2><?php echo htmlspecialchars($data['title'] ?? 'BS Computer Science Student', ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>
                    <?php echo nl2br(htmlspecialchars($data['intro'] ?? '', ENT_QUOTES, 'UTF-8')); ?>
                </p>
                <div class="button-row">
                    <a href="#education" class="btn black">Education</a>
                    <a href="#contact" class="btn white">Contact</a>
                </div>
            </div>

            <div class="profile-box">
                <div class="profile-circle"><?php echo htmlspecialchars(substr((string) ($data['name'] ?? 'N'), 0, 1), ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="profile-tag">BSCS</div>
                <div class="profile-tag bottom">PORTFOLIO</div>
            </div>
        </section>

        <section id="about" class="container section">
            <p class="small-title">ABOUT</p>
            <div class="about-box">
                <p>
                    <?php echo nl2br(htmlspecialchars($data['about'] ?? '', ENT_QUOTES, 'UTF-8')); ?>
                </p>
            </div>
        </section>

        <section id="skills" class="container section">
            <p class="small-title">SKILLS</p>
            <div class="skills-box">
                <?php foreach ($skills as $skill) : ?>
                    <?php if (trim($skill) !== '') : ?>
                        <span><?php echo htmlspecialchars(trim($skill), ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="education" class="container section">
            <p class="small-title">EDUCATION</p>
            <div class="edu-box">
                <h3><?php echo htmlspecialchars($data['education'] ?? 'Western Mindanao State University', ENT_QUOTES, 'UTF-8'); ?></h3>
                <p><?php echo htmlspecialchars($data['program'] ?? 'Bachelor of Science in Computer Science', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?php echo htmlspecialchars($data['education_location'] ?? 'Zamboanga City, Philippines', ENT_QUOTES, 'UTF-8'); ?></p>
                <p><?php echo htmlspecialchars($data['grad_date'] ?? 'Expected Graduation: August 2028', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>

            <div class="edu-box">
                <h3>Certifications &amp; Training</h3>
                <p><?php echo htmlspecialchars($data['certification'] ?? 'DevFest 2025 – Google Developer Groups', ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </section>

        <section id="contact" class="container section contact-box">
            <div>
                <p class="small-title">CONTACT</p>
                <h3>Let’s connect.</h3>
            </div>
            <div class="contact-links">
                <a href="mailto:<?php echo htmlspecialchars($data['email'] ?? 'ae202401727@wmsu.edu.ph', ENT_QUOTES, 'UTF-8'); ?>">Email</a>
                <a href="<?php echo htmlspecialchars($data['linkedin'] ?? 'https://www.linkedin.com/in/hanaaminulla996', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">LinkedIn</a>
                <a href="<?php echo htmlspecialchars($data['github'] ?? 'https://github.com/nurhana4minulla', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">GitHub</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer">
            <p><?php echo htmlspecialchars($data['footer'] ?? '© 2026 Nurhana C. Aminulla', ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="footer-links">
                <a href="<?php echo htmlspecialchars($data['linkedin'] ?? 'https://www.linkedin.com/in/hanaaminulla996', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">LinkedIn</a>
                <a href="<?php echo htmlspecialchars($data['github'] ?? 'https://github.com/nurhana4minulla', ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">GitHub</a>
                <a href="mailto:<?php echo htmlspecialchars($data['email'] ?? 'ae202401727@wmsu.edu.ph', ENT_QUOTES, 'UTF-8'); ?>">Email</a>
            </div>
        </div>
    </footer>
</body>
</html>
