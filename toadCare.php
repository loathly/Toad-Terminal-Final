<?php 
session_start();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Toad Care</title>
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
          <li><a href="logout.php">Sign Out</a></li>
          <li><a href="profile.php">Profile</a></li>
        <?php endif; ?>
        <li><a href="aboutUs.php">About</a></li>
      </ul>
    </div>
  </nav>

    <!-- PAGE HEADER -->
    <div class="page-hero">
        <h1>Toad Care Guide</h1>
        <p>Everything you need to keep your toad happy and healthy</p>
    </div>

    <!-- MAIN CONTENT -->
    <div style="max-width:1100px; margin:0 auto; padding:40px 24px 80px;">

        <!-- Fun fact bubble at top -->
        <div class="fact-bubble fade-in">
            Toads recognize routine, feed them at the same time and you’ll find them waiting to eat. Toads do not like being handled, and their skin is mildly toxic, so be sure to wear latex gloves if need to handle a toad.
        </div>

        <!-- INFO CARD GRID -->
        <div class="tile-grid" style="padding:0; margin-bottom:32px;">

            <!-- Housing -->
            <div class="tt-card fade-in">
                <h3 style="font-size:32px; margin-bottom:8px;">Housing</h3>
                <hr class="tt-divider" style="margin:10px 0;">
                <p style="color:var(--text-muted); font-size:1.5rem;">
                    <!-- Put your housing info here -->
                    A terrarium appropriate in size and shape habitat to accommodate normal behavior and exercise.
                </p>
            </div>

            <!-- Diet -->
            <div class="tt-card fade-in">
                <h3 style="font-size:32px; margin-bottom:8px;">Diet</h3>
                <hr class="tt-divider" style="margin:10px 0;">
                <p style="color:var(--text-muted); font-size:1.5rem;">
                    <!-- Put your diet info here -->
                    A variety of insects, including gut-loaded (recently fed) crickets, mealworms and waxworms.
                </p>
            </div>

            <!-- habitat maintenance -->
            <div class="tt-card fade-in">
                <h3 style="font-size:32px; margin-bottom:8px;">Habitat Maintenance</h3>
                <hr class="tt-divider" style="margin:10px 0;">
                <p style="color:var(--text-muted); font-size:1.5rem;">
                    <!-- Put your habitat maintenance info here -->
                    Thoroughly clean the habitat at least once a week scrub the tank and furnishings, rinse thoroughly with hot water, dry the tank and furnishings completely and add clean substrate.
            </div>

            <!-- grooming & hygiene -->
            <div class="tt-card fade-in">
                <h3 style="font-size:32px; margin-bottom:8px;">Hygiene</h3>
                <hr class="tt-divider" style="margin:10px 0;">
                <p style="color:var(--text-muted); font-size:1.5rem;">
                    <!-- Put your temperature info here -->
                    Don’t handle unless absolutely necessary. Always wear latex gloves when handling your Toad. Residue or oil on your skin can harm amphibians.
                </p>
            </div>

        </div>

        <!-- DETAILED INFO TABLE -->
        <h2 style="margin-bottom:16px;">Quick Reference</h2>
        <table class="info-table">
            <thead>
                <tr>
                    <th style="font-size: 14px;">Topic</th>
                    <th style="font-size: 14px;">Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-size: 12px;">Average adult size:</td>
                    <td style="font-size: 12px;">2 to 6 inches, depending on species</td>
                </tr>
                <tr>
                    <td style="font-size: 12px;">Average life span:</td>
                    <td style="font-size: 12px;">up to 10+ years with proper care, depending on species</td>
                </tr>
                <tr>
                    <td style="font-size: 12px;">Feeding Ammount</td>
                    <td style="font-size: 12px;">Feed juveniles daily, adults 2-3 times a week.</td>
                </tr>
                <tr>
                    <td style="font-size: 12px;">Normal behavior</td>
                    <td style="font-size: 12px;">Nocturnal and recognizes routine</td>
                </tr>
                <tr>
                    <td style="font-size: 12px;">Good signs</td>
                    <td style="font-size: 12px;">Active and alert, Eats regularly, Healthy skin, clear eyes, Maintains weight</td>
                </tr>
            </tbody>
        </table>


    </div>

    <!-- FOOTER -->
    <footer class="fixed">
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

</body>

</html>