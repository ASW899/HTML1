<?php
session_start();
include 'db.php';

if (!isset($_SESSION['library_user'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM books ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Books - GVHSS Mancha</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>GVHSS Mancha - School Library</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="logout.php">Sign Out (<?php echo htmlspecialchars($_SESSION['library_user']); ?>)</a>
        </nav>
    </header>

    <div class="container">
        <img 
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQHuqk9GAIy4Kpzqpa7Fw_laMpKHId1mbqpfV9J4_fEag&s=10" 
            alt="GVHSS Mancha Campus" 
            class="banner-img"
            style="height: 200px;"
        >

        <h2>Available Library Books</h2>
        <p style="margin-bottom: 10px; color: #555;">Browse textbooks, VHSE reference guides, and literature available at GVHSS Mancha.</p>

        <table>
            <thead>
                <tr>
                    <th>Book ID</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['book_title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td>
                                <?php if ($row['status'] == 'Available'): ?>
                                    <span class="status-available">Available</span>
                                <?php else: ?>
                                    <span class="status-issued"><?php echo htmlspecialchars($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No books found in the library database.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>GVHSS Mancha, Nedumangad - Aruvikkara Rd, Thiruvananthapuram, Kerala 695541</p>
        <p>Phone: 0472-2800159 / 0472-2812328 | &copy; 2026 GVHSS Mancha</p>
    </footer>

</body>
</html>
