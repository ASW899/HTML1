<?php
$file = 'notices.json';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $notices = file_exists($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];

    // Add new notice at the top of the list
    array_unshift($notices, [
        'title' => $title,
        'description' => $description,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    if (file_put_contents($file, json_encode($notices, JSON_PRETTY_PRINT))) {
        $message = "<p style='color: green; margin-bottom: 15px;'>Notice posted successfully!</p>";
    } else {
        $message = "<p style='color: red; margin-bottom: 15px;'>Error saving notice.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Post Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Greenwood High - Admin</h1>
        <nav>
            <a href="index.php">View Website</a>
        </nav>
    </header>

    <div class="container">
        <h2>Post a New Notice</h2>
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <label for="title">Notice Title:</label>
            <input type="text" id="title" name="title" required placeholder="e.g., Holiday Announcement">

            <label for="description">Notice Details:</label>
            <textarea id="description" name="description" rows="5" required placeholder="Enter full details here..."></textarea>

            <button type="submit">Publish Notice</button>
        </form>
    </div>

</body>
</html>
