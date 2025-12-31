<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AASTMT - Security Project 12th</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container logo-area">
            <div class="logo-text">
                <h1>Arab Academy for Science, Technology & Maritime Transport</h1>
                <p>Software Security Project 12th • Fall 2025</p>
            </div>
        </div>
    </header>

   <nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="login.php">Login</a></li> <li><a href="search.php">Library Search</a></li>
        <li><a href="guestbook.php">Student Board</a></li>
    </ul>
</nav>

    <div class="container">
        <div class="card">
            <h2>Welcome to the Student Portal</h2>
            <p>Please identify yourself to access the system.</p>
            
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

            <h3>Vulnerability Demonstration: Reflected XSS</h3>
            <p><em>Enter your name below. The system will echo it back to you.</em></p>
            
            <form method="GET" action="index.php">
                <input type="text" name="user" placeholder="Enter Student Name (e.g. Ali)">
                <button type="submit" class="btn">Login</button>
            </form>

            <?php
            if (isset($_GET['user'])) {
                // VULNERABLE CODE
                echo "<div style='margin-top: 20px; padding: 15px; background: #e3f2fd; border-left: 5px solid #2196f3;'>";
                echo "<strong>Welcome back, " . $_GET['user'] . "!</strong>";
                echo "</div>";
            }
            ?>
        </div>
    </div>

    <footer>
        &copy; 2025 AASTMT Computer Science Department. All Rights Reserved.
    </footer>

</body>
</html>