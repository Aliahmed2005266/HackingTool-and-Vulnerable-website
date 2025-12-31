<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Search - AASTMT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="container logo-area">
            <div class="logo-text">
                <h1>Arab Academy for Science, Technology & Maritime Transport</h1>
                <p>Digital Library Access</p>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php" style="color: var(--aast-gold);">Library Search</a></li>
            <li><a href="guestbook.php">Student Board</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Search Library Resources</h2>
            <p>Use the search bar below to find books, hardware, or resources.</p>
            
            <form method="GET" action="search.php">
                <input type="text" name="q" placeholder="Search by title...">
                <button type="submit" class="btn">Search Database</button>
            </form>

            <?php
            if (isset($_GET['q'])) {
                $search = $_GET['q'];
                
                // VULNERABLE CODE
                $sql = "SELECT * FROM products WHERE name LIKE '%$search%'";
                echo "<p style='color: #999; font-size: 0.8rem;'>Debug Query: <code>$sql</code></p>"; 
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    echo "<table style='width:100%; border-collapse: collapse; margin-top: 20px;'>";
                    echo "<tr style='background:#f4f4f4; text-align:left;'>
                            <th style='padding:10px;'>Resource Name</th>
                            <th style='padding:10px;'>Description</th>
                            <th style='padding:10px;'>Fee</th>
                          </tr>";
                    while($row = $result->fetch_assoc()) {
                        echo "<tr style='border-bottom:1px solid #ddd;'>";
                        echo "<td style='padding:10px; font-weight:bold;'>" . $row["name"] . "</td>";
                        echo "<td style='padding:10px;'>" . $row["description"] . "</td>";
                        echo "<td style='padding:10px;'>$" . $row["price"] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p style='color: red; margin-top: 20px;'>No resources found.</p>";
                }
            }
            ?>
        </div>
    </div>

</body>
</html>