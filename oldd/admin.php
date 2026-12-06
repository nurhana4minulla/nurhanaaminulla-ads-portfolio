<?php
require __DIR__ . '/db.php';

$data = getPortfolioData();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    savePortfolioData($_POST);
    $data = getPortfolioData();
    $message = 'Profile updated successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <div class="admin-header">
            <div>
                <p class="small-title">ADMIN PANEL</p>
                <h1>Edit Portfolio Details</h1>
            </div>
            <a href="index.php" class="btn black">View Portfolio</a>
        </div>

        <?php if ($message): ?>
            <div class="admin-message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="post" class="admin-form">
            <div class="form-grid">
                <label>
                    Name
                    <input type="text" name="name" value="<?php echo htmlspecialchars($data['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Title
                    <input type="text" name="title" value="<?php echo htmlspecialchars($data['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label class="full-width">
                    Intro
                    <textarea name="intro" rows="4"><?php echo htmlspecialchars($data['intro'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </label>

                <label class="full-width">
                    About
                    <textarea name="about" rows="5"><?php echo htmlspecialchars($data['about'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </label>

                <label>
                    Location
                    <input type="text" name="location" value="<?php echo htmlspecialchars($data['location'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Phone
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Email
                    <input type="email" name="email" value="<?php echo htmlspecialchars($data['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    LinkedIn URL
                    <input type="url" name="linkedin" value="<?php echo htmlspecialchars($data['linkedin'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    GitHub URL
                    <input type="url" name="github" value="<?php echo htmlspecialchars($data['github'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label class="full-width">
                    Skills
                    <input type="text" name="skills" value="<?php echo htmlspecialchars($data['skills'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Education
                    <input type="text" name="education" value="<?php echo htmlspecialchars($data['education'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Program
                    <input type="text" name="program" value="<?php echo htmlspecialchars($data['program'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Education Location
                    <input type="text" name="education_location" value="<?php echo htmlspecialchars($data['education_location'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label>
                    Graduation Date
                    <input type="text" name="grad_date" value="<?php echo htmlspecialchars($data['grad_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label class="full-width">
                    Certification
                    <input type="text" name="certification" value="<?php echo htmlspecialchars($data['certification'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>

                <label class="full-width">
                    Footer Text
                    <input type="text" name="footer" value="<?php echo htmlspecialchars($data['footer'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </label>
            </div>

            <div class="admin-actions">
                <button type="submit" class="btn black">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>
