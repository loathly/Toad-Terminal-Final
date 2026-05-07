<?php
session_start();
include("connection.php");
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
  <style>
    .row.content {
      min-height: calc(100vh - 160px);
    }

    body {
      padding-bottom: 60px;
    }

    /* ── BASE ── */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    body {
      font-family: var(--font-body);
      font-size: 17px;
      background-color: var(--bog-deep);
      background-image:
        radial-gradient(ellipse at 10% 20%, rgba(20, 42, 20, 0.8) 0%, transparent 55%),
        radial-gradient(ellipse at 90% 80%, rgba(26, 42, 20, 0.6) 0%, transparent 50%);
      color: var(--text-main);
      min-height: 100vh;
      line-height: 1.7;
    }

    h1,
    h2,
    h3 {
      font-family: var(--font-display);
      letter-spacing: 0.03em;
      color: var(--gold);
    }

    h4,
    h5,
    h6 {
      font-family: var(--font-body);
      font-weight: 600;
      color: var(--lichen);
    }

    a {
      color: var(--lichen);
      transition: color 0.2s;
    }

    a:hover {
      color: var(--pale-gold);
      text-decoration: none;
    }

    p {
      color: var(--text-main);
    }

    /* ── LAYOUT ── */
    .blog-layout {
      max-width: 800px;
      margin: 0 auto;
      padding: 32px 24px;
      display: block;
    }

    /* ── POST CARD ── */
    .post-card {
      background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
      border: 1px solid rgba(100, 160, 80, 0.2);
      border-radius: var(--radius-lg);
      padding: 28px 30px;
      margin-bottom: 20px;
      transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
      position: relative;
      overflow: hidden;
      animation: fadeIn 0.4s ease forwards;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .post-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, transparent, var(--amber), transparent);
      opacity: 0;
      transition: opacity 0.2s;
    }

    .post-card:hover {
      transform: translateY(-2px);
      border-color: rgba(100, 160, 80, 0.4);
      box-shadow: var(--shadow-glow), var(--shadow-deep);
    }

    .post-card:hover::before {
      opacity: 1;
    }

    .post-card.hidden {
      display: none;
    }

    .post-card h3 {
      font-size: 20px;
      margin: 0 0 8px;
      font-family: var(--font-display);
      color: var(--gold);
    }

    .post-card h3 a {
      color: inherit;
    }

    .post-card h3 a:hover {
      color: var(--pale-gold);
    }

    /* ── POST META ROW (avatar + name + date) ── */
    .post-meta-row {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }

    .post-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 2px solid var(--moss);
      object-fit: cover;
      flex-shrink: 0;
    }

    .post-author {
      font-family: var(--font-mono);
      font-size: 15px;
      color: var(--lichen);
      font-weight: 600;
      text-decoration: none;
    }

    .post-author:hover {
      color: var(--pale-gold);
      text-decoration: none;
    }

    .post-date {
      font-family: var(--font-mono);
      font-size: 12px;
      color: var(--text-muted);
    }

    .post-excerpt {
      color: var(--text-main);
      font-size: 16px;
      margin-bottom: 16px;
      line-height: 1.6;
    }

    .post-footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 16px;
      padding-top: 12px;
      border-top: 1px solid rgba(100, 160, 80, 0.12);
      flex-wrap: wrap;
      gap: 8px;
    }

    .post-stats {
      font-family: var(--font-mono);
      font-size: 14px;
      color: var(--text-muted);
      display: flex;
      gap: 14px;
    }

    .post-stats span {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    /* ── BUTTON ── */
    .btn-toad {
      display: inline-block;
      padding: 7px 20px;
      background: linear-gradient(135deg, var(--bog-green) 0%, var(--moss) 100%);
      color: var(--cream);
      font-family: var(--font-mono);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      border: 1px solid var(--fern);
      border-radius: var(--radius-pill);
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
    }

    .btn-toad:hover {
      background: linear-gradient(135deg, var(--moss) 0%, var(--fern) 100%);
      color: var(--pale-gold);
      transform: translateY(-1px);
      box-shadow: 0 4px 14px rgba(100, 200, 80, 0.3);
      border-color: var(--lichen);
    }

    /* ── NO RESULTS ── */
    #no-results {
      text-align: center;
      padding: 60px 20px;
      display: none;
    }

    #no-results .frog-icon {
      font-size: 4rem;
      display: block;
      margin-bottom: 16px;
    }

    #no-results p {
      color: var(--text-muted);
      font-style: italic;
      font-size: 1.1rem;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 600px) {
      .filter-bar {
        flex-direction: column;
        align-items: flex-start;
      }

      .filter-search {
        margin-left: 0;
        width: 100%;
      }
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

  <!-- MAIN LAYOUT -->
  <div class="blog-layout">
    <main>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <a href="createPost.php" class="btn-toad">+ New Post</a>
      </div>

      <?php
      $defaultPic = "https://californiaherps.com/frogs/images/apunctatusrivrs823.jpg";

      $sql = "SELECT p.postID, p.title, p.content, p.datePosted, p.likes, p.disLikes,
                     u.userID, u.userName, u.profilePic
              FROM posts p
              JOIN users u ON p.userID = u.userID
              ORDER BY p.datePosted DESC";

      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
          $avatarSrc = !empty($row['profilePic'])
            ? htmlspecialchars($row['profilePic'])
            : $defaultPic;
          $authorName = htmlspecialchars($row['userName']);
          $profileURL = "profile.php?userID=" . (int) $row['userID'];
          ?>
          <article class="post-card" data-title="<?= htmlspecialchars($row['title']) ?>">

            <h3><?= htmlspecialchars($row['title']) ?></h3>

            <div class="post-meta-row">
              <a href="<?= $profileURL ?>">

                <?php
                $avatar = !empty($row['profilePic'])
                  ? $row['profilePic']
                  : $defaultPic;
                ?>

                <img class="post-avatar" src="<?= htmlspecialchars($avatar) ?>" alt="<?= $authorName ?>"
                  onerror="this.src='<?= $defaultPic ?>'">

              </a>
              <a href="<?= $profileURL ?>" class="post-author"><?= $authorName ?></a>
              <span class="post-date"><?= date("F j, Y", strtotime($row['datePosted'])) ?></span>
            </div>

            <p class="post-excerpt">
              <?= nl2br(htmlspecialchars($row['content'])) ?>
            </p>

            <div class="post-footer-row">
              <div class="post-stats">
                <span>Ribbits <?= (int) $row['likes'] ?></span>
                <span>Croaks <?= (int) $row['disLikes'] ?></span>
              </div>

              <div style="display:flex; gap:8px; align-items:center;">
                <a href="viewPost.php?id=<?= (int) $row['postID'] ?>" class="btn-toad">Read More</a>

                <?php $loggedInUserID = $_SESSION['userID'] ?? null;
                $isAdmin = $_SESSION['admin'] ?? 0;

                if (
                  (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) ||
                  ($loggedInUserID !== null && $loggedInUserID == $row['userID'])
                ): ?>
                  <form method="post" action="deletePost.php" style="display:inline;"
                    onsubmit="return confirm('Delete this post permanently?')">
                    <input type="hidden" name="postID" value="<?= (int) $row['postID'] ?>">
                    <button type="submit" name="delete_post" class="btn-toad" style="background:linear-gradient(135deg,#6b1f1f,#9b2b2b);
             border-color:#c84040; color:#ffcaca;">
                      Delete
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

          </article>
          <?php
        endwhile;
      else:
        echo "<p style='color:white; text-align:center;'>No posts found in the swamp.</p>";
      endif;
      ?>

      <!-- NO RESULTS -->
      <div id="no-results">
        <p>No posts match your search. The swamp is quiet.</p>
      </div>
    </main>
  </div>

  <!-- FOOTER -->
  <footer class="fixed">
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

</body>

</html>