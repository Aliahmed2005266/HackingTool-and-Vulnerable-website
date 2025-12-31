<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Board - AASTMT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container logo-area">
            <div class="logo-text">
                <h1>Arab Academy for Science, Technology & Maritime Transport</h1>
                <p>Student Discussion Board</p>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php">Library Search</a></li>
            <li><a href="guestbook.php" style="color: var(--aast-gold);">Student Board</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Post a Public Announcement</h2>
            <form method="POST" action="guestbook.php">
                <input type="text" name="username" placeholder="Student ID / Name" required>
                <textarea name="comment" placeholder="Write your announcement here..." rows="4" required></textarea>
                <button type="submit" name="submit" class="btn">Post Announcement</button>
            </form>
        </div>

        <?php
        if (isset($_POST['submit'])) {
            $user = $_POST['username'];
            $comment = $_POST['comment'];
            // VULNERABLE CODE
            $sql = "INSERT INTO comments (username, comment) VALUES ('$user', '$comment')";
            $conn->query($sql);
        }
        ?>

        <div class="card" style="margin-bottom: 50px;">
            <h3>Recent Announcements</h3>
            <?php
            $sql = "SELECT * FROM comments ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div style='border-bottom:1px solid #eee; padding: 15px 0;'>";
                    echo "<div style='color: var(--aast-blue); font-weight: bold; margin-bottom: 5px;'>" . $row['username'] . " says:</div>";
                    // VULNERABLE OUTPUT
                    echo "<div style='color: #444;'>" . $row['comment'] . "</div>"; 
                    echo "</div>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>