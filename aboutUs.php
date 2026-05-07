<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>About Us — Toad Terminal</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="updStyle.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <style>
    body {
      padding-bottom: 60px;
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 16px;
      max-width: 900px;
      margin: 32px auto;
      padding: 0 20px;
    }

    .team-card {
      background: linear-gradient(145deg, var(--bog-dark), var(--bog-mid));
      border: 1px solid rgba(100, 160, 80, 0.2);
      border-radius: var(--radius-lg);
      padding: 24px 16px;
      text-align: center;
      transition: all 0.2s;
    }

    .team-card:hover {
      transform: translateY(-3px);
      border-color: rgba(100, 160, 80, 0.45);
      box-shadow: var(--shadow-glow);
    }

    .team-avatar {
      font-size: 24px;
      margin-bottom: 10px;
      display: block;
    }

    .team-name {
      font-family: var(--font-mono);
      font-size: 15px;
      color: var(--gold);
      margin-bottom: 4px;
    }

    .team-role {
      font-size: 12px;
      color: var(--text-muted);
      font-style: italic;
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
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <!-- HERO -->
  <div class="page-hero">
    <h1>About Us</h1>
    <p>The crew behind the swamp</p>
  </div>

  <!-- ABOUT TEXT -->
  <div style="max-width:700px; margin:40px auto; padding:0 24px; text-align:center;">
    <div class="fact-bubble" style="text-align:left;">
      Toad Terminal is a group project built with care, curiosity, and a healthy appreciation for amphibians. It's a
      social platform for toad enthusiasts to blog, play games, and connect with fellow swamp dwellers.
    </div>
  </div>

  <!-- TEAM GRID -->
  <h3 style="text-align:center; font-size:1.2rem; margin-bottom:0;">Team Toad</h3>

  <div class="team-grid">
    <div class="team-card fade-in" style="animation-delay:0.05s">
      <span class="team-avatar">🐸</span>
      <div class="team-name">Braylon Ezernack</div>
      <div class="team-role">Toad Architect</div>
    </div>
    <div class="team-card fade-in" style="animation-delay:0.1s">
      <span class="team-avatar">🐸</span>
      <div class="team-name">Trey Linscott</div>
      <div class="team-role">Swamp Engineer</div>
    </div>
    <div class="team-card fade-in" style="animation-delay:0.15s">
      <span class="team-avatar">🐸</span>
      <div class="team-name">Tristin Mancilla</div>
      <div class="team-role">Pond Designer</div>
    </div>
    <div class="team-card fade-in" style="animation-delay:0.2s">
      <span class="team-avatar">🐸</span>
      <div class="team-name">Samuel Schulman</div>
      <div class="team-role">Lily Pad Dev</div>
    </div>
    <div class="team-card fade-in" style="animation-delay:0.25s">
      <span class="team-avatar">🐸</span>
      <div class="team-name">Dawson McKee</div>
      <div class="team-role">Toad Whisperer</div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="fixed">
    Toad Terminal
  </footer>

</body>

</html>