<?php
session_start();

include("connection.php");
include("functions.php");

$toadData = null;

if (isset($_GET['getRandom'])) {
    $sql = "SELECT name, location, KingGenSpec, description FROM toad ORDER BY RAND() LIMIT 1";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $toadData = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Toad Database</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="updStyle2.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        .info-table {
            font-size: 1.5rem;
        }

        .fact-bubble strong {
            font-size: 2.0rem;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->
    <nav class="tt-navbar">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;">
            <a href="mainPage.php" class="brand">
                <span class="brand-text">Toad Terminal</span>
            </a>
            <ul class="tt-nav-links">
                <?php if (!isset($_SESSION['email'])): ?>
                    <li><a href="index.php">Sign In</a></li>
                <?php else: ?>
                    <li><a href="logout.php">Sign Out</a></li>
                    <li><a href="profile.php">Profile</a></li>
                <?php endif; ?>
                <li><a href="aboutUs.php">About</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-hero">
        <h1>Toad of the Day</h1>
        <p>Discover a random toad from our collection</p>
    </div>

    <div class="text-center mt-3" style="padding-bottom: 80px;">

        <!-- TOAD IMAGE -->
        <img id="toadImage"
            src="<?php echo $toadData && !empty($toadData['image']) ? htmlspecialchars($toadData['image']) : 'https://www.rekoforest.org/wp-content/uploads/2023/07/rer-frog-vs-toad.jpg'; ?>"
            alt="Toad"
            style="max-width:400px; width:90%; border-radius:12px; border:3px solid var(--amber); box-shadow: 0 0 20px rgba(200,130,26,0.3);">

        <!-- SPEECH BUBBLE / TOAD INFO -->
        <?php if ($toadData): ?>
            <div class="fact-bubble mt-2 fade-in" style="margin: 16px 20% 0;">
                <strong style="color:var(--gold); font-family:var(--font-display); font-size:2.0rem;">
                    <?php echo htmlspecialchars($toadData['name']); ?>
                </strong>
            </div>
            <div class="tt-card fade-in" style="max-width:500px; margin: 16px auto 0; text-align:left;">
                <table class="info-table">
                    <tbody>
                        <tr>
                            <td><strong>Genus &amp; Species</strong></td>
                            <td><?php echo htmlspecialchars($toadData['KingGenSpec']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Location</strong></td>
                            <td><?php echo htmlspecialchars($toadData['location']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Description</strong></td>
                            <td><?php echo htmlspecialchars($toadData['description']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div id="bubble" class="fact-bubble mt-2" style="margin: 16px 20% 0;">
                Press the button to meet a toad!
            </div>
        <?php endif; ?>

        <!-- BUTTON -->
        <form method="GET" class="mt-3">
            <input type="hidden" name="getRandom" value="1">
            <button class="btn-toad btn-toad-gold" type="submit">
                Get a Random Toad
            </button>
        </form>

    </div>

    <!-- FOOTER -->
    <footer class="fixed">
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

</body>

</html>