<?php
session_start();
require 'connection.php';

$sql = "SELECT name, imgpath, location, kinggenspec, description FROM toad";
//no toxicity
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Toad Terminal</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="updStyle2.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>

    <nav class="tt-navbar">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;">
            <a href="mainPage.php" class="brand">
                <span class="brand-text">Toad Terminal</span>
            </a>

            <ul class="tt-nav-links">
                <?php if (!isset($_SESSION['email'])): ?>
                    <li><a href="index.php">Sign In</a></li>
                <?php else: ?>
                    <li><a href="index.php">Sign Out</a></li>
                <?php endif; ?>

                <li><a href="profile.php">Profile</a></li>
                <li><a href="aboutUs.html">About</a></li>
            </ul>
        </div>
    </nav>

    <!--Search Box-->
    <div class="container" style="margin-top:20px;">
        <input type="text" id="searchInput" placeholder="Search..." style="margin-top:20px">
    </div>

    <!--Search Function-->
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#toadTable tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>

    <div class="container" style="margin-top:2px; ">
        <?php
        if ($result && $result->num_rows > 0) {
            echo "<table id='toadTable' class='info-table'>";

            //Header Labels
            echo "<thead>
          <tr>
            <th style='font-size: 14px;'>Name</th>
            <th style='font-size: 14px;'>Picture</th>
            <th style='font-size: 14px;'>Genus Species</th>
            <th style='font-size: 14px;'>Location</th>
            <th style='font-size: 14px;'>Description</th>
            
          </tr>
          </thead>";

            //Send to table
            while ($row = $result->fetch_assoc()) {
                echo "<tr style='font-size: 14px;'>";
                echo "<td style='font-size: 14px;'>" . ($row["name"]) . "</td>";
                //Display Actual Img 
                echo "<td ><img src='" . htmlspecialchars($row["imgpath"]) . "' style='width:100px; height:auto;'></td>";
                //echo "<td>". htmlspecialchars($row["imgpath"]) ."</td>";
                echo "<td style='font-size: 14px;'>" . ($row["kinggenspec"]) . "</td>";
                echo "<td style='font-size: 14px;'>" . ($row["location"]) . "</td>";
                echo "<td style='font-size: 14px;'>" . ($row["description"]) . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No records found.</p>";
        }
        ?>
    </div>
    <div style="margin-top:100px;"></div>

    <footer class="fixed">
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

</body>

</html>