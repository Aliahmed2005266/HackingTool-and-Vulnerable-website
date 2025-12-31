<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login - AASTMT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container logo-area">
            <div class="logo-text">
                <h1>Arab Academy for Science, Technology & Maritime Transport</h1>
                <p>Student Portal Login</p>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="login.php" style="color: var(--aast-gold);">Login (Unhashed)</a></li>
            <li><a href="search.php">Library Search</a></li>
            <li><a href="guestbook.php">Student Board</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card" style="max-width: 500px; margin: 40px auto;">
            <h2 style="text-align: center;">Portal Login</h2>
            <p style="text-align: center; color: #666;">Enter your credentials to access grades.</p>
            
            <form method="POST" action="login.php">
                <label>Username</label>
                <input type="text" name="username" placeholder="e.g. admin">
                
                <label>Password</label>
                <input type="password" name="password" placeholder="e.g. admin123" style="width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px;">
                
                <button type="submit" name="login" class="btn" style="width: 100%; margin-top: 10px;">Sign In</button>
            </form>

            <?php
            if (isset($_POST['login'])) {
                $user = $_POST['username'];
                $pass = $_POST['password'];

                // VULNERABILITY 1: SQL Injection risk
                // VULNERABILITY 2: Comparing Plain Text passwords (No Hashing)
                $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo "<div style='margin-top: 20px; padding: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px;'>";
                    echo "<strong>Success!</strong> Logged in as " . $row['username'];
                    echo "<br><em>(Your password is stored as: " . $row['password'] . ")</em>";
                    echo "</div>";
                } else {
                    echo "<div style='margin-top: 20px; padding: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px;'>";
                    echo "<strong>Error:</strong> Invalid username or password.";
                    echo "</div>";
                }
            }
            ?>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <p style="font-size: 0.9rem; color: #888;">
                <strong>Security Note:</strong> This form is vulnerable to SQL Injection.<br>
                Try Username: <code>admin' #</code> and any password.
            </p>
        </div>
    </div>

</body>
</html>