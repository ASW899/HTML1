<?php
$file = 'notices.json';

// Create default notices if the file doesn't exist yet
if (!file_exists($file)) {
    $default_notices = [
        [
            'title' => 'Annual Sports Day',
            'description' => 'The Annual Sports Day will be held on Friday at the main ground. All students must wear their house uniforms.',
            'created_at' => date('Y-m-d H:i:s')
        ],
        [
            'title' => 'Parent-Teacher Meeting',
            'description' => 'PTM for Grades 1 to 10 is scheduled for next Saturday from 9:00 AM to 12:00 PM.',
            'created_at' => date('Y-m-d H:i:s')
        ]
    ];
    file_put_contents($file, json_encode($default_notices, JSON_PRETTY_PRINT));
}

$notices = json_decode(file_get_contents($file), true) ?: [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greenwood High School</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Greenwood High</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#notices">Notices</a>
            <a href="admin.php">Admin Panel</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Welcome to Greenwood High School</h2>
        <p>Empowering students for a brighter future through excellence in education.</p>
    </section>

    <div class="container" id="about">
        <h2>About Us</h2>
        <p>Founded in 1995, Greenwood High provides a holistic learning environment focusing on academics, sports, and character building.</p>
    </div>

    <div class="container" id="notices">
        <h2>Latest School Notices</h2>
        <?php if (!empty($notices)): ?>
            <?php foreach ($notices as $notice): ?>
                <div class="notice-card">
                    <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                    <small>Posted on: <?php echo htmlspecialchars($notice['created_at']); ?></small>
                    <p><?php echo nl2br(htmlspecialchars($notice['description'])); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No notices available at the moment.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2026 Greenwood High School. All Rights Reserved.</p>
    </footer>

</body>
</html>
