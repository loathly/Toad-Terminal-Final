<?php 
session_start();

?>

<!DOCTYPE html>
<html>

<head>
    <!--<meta name="viewport" content="width=device-width, initial-scale=1.0" /> -->
    <title>Games </title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="updStyle.css">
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

    <!-- TILE GRID -->
    <div id="explore" style="max-width:1100px; margin:0 auto; padding:40px 20px 20px;">
        <h2 style="text-align:center; margin-bottom:6px; font-size:50;">Are You Ready to Tussle</h2>
        <p style="text-align:center; color:var(--text-muted); margin-bottom:32px; font-style:italic;">Take a break and enjoy the pond</p>
    </div>

    <div class="tile-grid">
        <a href="testGame.html" class="tile fade-in" style="animation-delay:0.05s">
            <span class="tile-icon">🎮</span>
            <div class="tile-title">Escape The Cage</div>
            <div class="tile-desc">Can you escape the cage?</div>
        </a>
    </div>

    <div class="tile-grid">
        <a href="toadJump.html" class="tile fade-in" style="animation-delay:0.05s">
            <span class="tile-icon">🎮</span>
            <div class="tile-title">Toad Jump</div>
            <div class="tile-desc">Can you hop your way up?</div>
        </a>
    </div>

    <!-- FOOTER -->
    <footer>
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>
</body>