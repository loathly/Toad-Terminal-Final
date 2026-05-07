<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <title>Toad Terminal</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="updStyle.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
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

  <!-- HERO -->
  <div class="page-hero" style="padding-bottom:60px;">
    <div style="font-size:64px; margin-bottom:12px; animation: toadbob 2.5s ease-in-out infinite;">🐸</div>
    <h1>Welcome to Toad Terminal</h1>
    <p>Your swampy corner of the internet, games, facts, and fellow toad enthusiasts</p>
    <div style="margin-top:24px;">
      <?php if (!isset($_SESSION['email'])): ?>
        <a href="index.php" class="btn-toad btn-toad-gold" style="margin:6px;">Sign In / Register</a>
      <?php endif; ?>

      <a href="#explore" class="btn-toad" style="margin:6px;">Explore ↓</a>
    </div>
  </div>

  <!-- TILE GRID -->
  <div id="explore" style="max-width:1100px; margin:0 auto; padding:40px 20px 20px;">
    <h2 style="text-align:center; margin-bottom:6px; font-size:50;">What's in the Swamp?</h2>
    <p style="text-align:center; color:var(--text-muted); margin-bottom:32px; font-style:italic;">Dive into any pond you
      like</p>
  </div>

  <div class="tile-grid">
    <a href="games.php" class="tile fade-in">
      <span class="tile-icon">🎮</span>
      <div class="tile-title">Toad Games</div>
      <div class="tile-desc">Hop into mini-games and earn the highest score</div>
    </a>

    <a href="toadoftheday.php" class="tile fade-in">
      <span class="tile-icon">🐸</span>
      <div class="tile-title">Toad of the Day</div>
      <div class="tile-desc">Click and learn about toads</div>
    </a>
    <a href="toadCare.php" class="tile fade-in">
      <span class="tile-icon">🏥</span>
      <div class="tile-title">Toad Care</div>
      <div class="tile-desc">Tips for keeping your toad happy & healthy</div>
    </a>

    <a href="Chatpage.php" class="tile fade-in">
      <span class="tile-icon">📜</span>
      <div class="tile-title">Swamp Chain</div>
      <div class="tile-desc">See whats happening in the swamp</div>
    </a>

    <a href="leaderboard.php" class="tile fade-in">
      <span class="tile-icon">🏆</span>
      <div class="tile-title">Leaderboard</div>
      <div class="tile-desc">Top toad gamers</div>
    </a>

    <a href="toadEncyc.php" class="tile fade-in">
      <span class="tile-icon">📚</span>
      <div class="tile-title">Toad Encyclopedia</div>
      <div class="tile-desc">Eveyrthing to know about toads</div>
    </a>

    <a href="profile.php" class="tile fade-in">
      <span class="tile-icon">😁</span>
      <div class="tile-title">Profile</div>
      <div class="tile-desc">Build your swamp</div>
    </a>

    <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1): ?>
      <a href="userList.php" class="tile fade-in">
        <span class="tile-icon">🗑️</span>
        <div class="tile-title">Delete Users</div>
        <div class="tile-desc">Ban the toads</div>
      </a>
    <?php endif; ?>


  </div>

  <!-- QUICK TOAD FACT -->
  <div style="max-width:700px; margin:40px auto 80px; padding:0 20px;">
    <div class="fact-bubble fade-in">
      <strong
        style="color:var(--gold); font-family:var(--font-mono); font-size:16px; text-transform:uppercase; letter-spacing:0.1em;">Did
        You Know?</strong>
      <p style="margin-top:8px; margin-bottom:0;">A group of toads is called a <em>knot</em>. Welcome to the knot.
      </p>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

</body>

</html>