<?php
session_start();
include 'db.php';

if (isset($_SESSION['library_user'])) {
    header("Location: view_books.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['library_user'] = $username;
        header("Location: view_books.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - GVHSS Mancha Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>GVHSS Mancha - Library Sign In</h1>
        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <div class="container" style="max-width: 500px;">
        <img 
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQHuqk9GAIy4Kpzqpa7Fw_laMpKHId1mbqpfV9J4_fEag&s=10" 
            alt="GVHSS Mancha Campus" 
            class="banner-img"
            style="height: 180px;"
        >

        <h2>Sign In to View Books</h2>
        <p style="margin-bottom: 15px; color: #555;">Please sign in with your student or staff account to access the school library catalog.</p>

        <?php if ($error != ""): ?>
            <div class="msg-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required placeholder="Enter username">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required placeholder="Enter password">

            <button type="submit">Sign In</button>
        </form>

        <p style="margin-top: 15px; font-size: 13px; color: #666;">
            <strong>Demo Logins:</strong><br>
            Student: <code>student</code> / <code>books123</code><br>
        </p>
    </div>

    <footer>
        <p>GVHSS Mancha, Nedumangad | School Library Portal</p>
    </footer>

</body>
</html>
