<?php
include 'db.php';

$sql = "SELECT * FROM notices ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GVHSS Mancha - Nedumangad</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>GVHSS Mancha</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#courses">Courses</a>
            <a href="#notices">Notices</a>
            <a href="login.php">View Books</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Govt. Vocational Higher Secondary School, Mancha</h2>
        <p>Nedumangad, Thiruvananthapuram, Kerala - 695541 | School Code: 901022</p>
    </section>

    <div class="container" id="about">
        <img 
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQHuqk9GAIy4Kpzqpa7Fw_laMpKHId1mbqpfV9J4_fEag&s=10" 
            alt="GVHSS Mancha Campus" 
            class="banner-img"
        >
        <h2>About Our School</h2>
        <p>
            Established in the 1960s, Government Vocational Higher Secondary School (GVHSS), Mancha is a premier 
            state-run institution in Nedumangad, Thiruvananthapuram. Managed by the Department of General Education, 
            Government of Kerala, our school blends secondary and higher secondary academics with practical vocational training.
        </p>
    </div>

    <div class="container" id="courses">
        <h2>Academics &amp; Streams</h2>
        <ul class="info-list">
            <li><strong>High School Section:</strong> Classes 8 to 10 (Kerala State Syllabus)</li>
            <li><strong>Higher Secondary (HSS):</strong> Plus One &amp; Plus Two Streams</li>
            <li><strong>Vocational Higher Secondary (VHSE):</strong> Skill-oriented technical &amp; career courses</li>
        </ul>
    </div>

    <div class="container" id="notices">
        <h2>Latest School Notices</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="notice-card">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <small>Posted on: <?php echo $row['created_at']; ?></small>
                    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No notices posted yet.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>GVHSS Mancha, Nedumangad - Aruvikkara Rd, Thiruvananthapuram, Kerala 695541</p>
        <p>Phone: 0472-2800159 / 0472-2812328 | &copy; 2026 GVHSS Mancha</p>
    </footer>

</body>
</html>
