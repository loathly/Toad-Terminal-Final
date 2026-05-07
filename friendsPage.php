<?php
session_start();
include("connection.php");

$name = "Guest";
$profileUserID = null;
$profilePic = null;

if (isset($_SESSION['email'])) {
  $email = $_SESSION['email'];
  $query = "SELECT userID, userName, profilePic FROM users WHERE email = '$email' LIMIT 1";
  $result = mysqli_query($conn, $query);
  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['userName'];
    $profileUserID = $row['userID'];
    $profilePic = $row['profilePic'];
  }
}

/* -----------------------
   SEARCH USER
------------------------ */
$searchResult = null;
$searchMsg = "";

if (isset($_POST['search'])) {
  $term = trim($_POST['search_term']);
  $stmt = $conn->prepare("SELECT userID, userName, email FROM users WHERE userName = ? OR email = ? LIMIT 1");
  $stmt->bind_param("ss", $term, $term);
  $stmt->execute();
  $searchResult = $stmt->get_result()->fetch_assoc();
  if (!$searchResult) {
    $searchMsg = "No user found with that username or email.";
  }
}

/* -----------------------
   ADD FRIEND
------------------------ */
if (isset($_POST['add_friend']) && $profileUserID) {
  $friendID = (int) $_POST['friendID'];

  // Check not already friends and not adding yourself
  if ($friendID !== $profileUserID) {
    $check = $conn->query("SELECT * FROM friends WHERE userID = $profileUserID AND friendID = $friendID");
    if ($check->num_rows === 0) {
      $conn->query("INSERT INTO friends (userID, friendID) VALUES ($profileUserID, $friendID)");
      $conn->query("INSERT INTO friends (userID, friendID) VALUES ($friendID, $profileUserID)");
    }
  }
  header("Location: friendsPage.php");
  exit;
}

/* -----------------------
   REMOVE FRIEND
------------------------ */
if (isset($_POST['remove_friend']) && $profileUserID) {
  $friendID = (int) $_POST['friendID'];
  $conn->query("DELETE FROM friends WHERE (userID = $profileUserID AND friendID = $friendID) OR (userID = $friendID AND friendID = $profileUserID)");
  header("Location: friendsPage.php");
  exit;
}

/* -----------------------
   GET FRIENDS LIST
------------------------ */
$friendsList = null;
if ($profileUserID) {
  $friendsList = $conn->query("
        SELECT u.userID, u.userName, u.profilePic
        FROM friends f
        JOIN users u ON f.friendID = u.userID
        WHERE f.userID = $profileUserID
        ORDER BY u.userName ASC
    ");
}

$defaultPic = "https://californiaherps.com/frogs/images/apunctatusrivrs823.jpg";
$avatarSrc = $profilePic ? htmlspecialchars($profilePic) : $defaultPic;
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Friends — Toad Terminal</title>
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

    .profile-wrap {
      max-width: 960px;
      margin: 0 auto;
      padding: 32px 24px 80px;
      display: grid;
      grid-template-columns: 240px 1fr;
      gap: 24px;
    }

    .profile-sidebar {
      background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
      border: 1px solid rgba(100, 160, 80, 0.2);
      border-radius: var(--radius-lg);
      padding: 24px;
      height: fit-content;
      text-align: center;
    }

    .profile-sidebar img {
      border-radius: 50%;
      border: 3px solid var(--moss);
      margin-bottom: 14px;
    }

    .profile-sidebar .blog-title {
      font-family: var(--font-display);
      font-size: 18px;
      color: var(--gold);
      margin-bottom: 16px;
    }

    .profile-sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
      text-align: left;
    }

    .profile-sidebar ul li a {
      display: block;
      padding: 8px 12px;
      border-radius: var(--radius-md);
      font-family: var(--font-mono);
      font-size: 16px;
      color: var(--lichen);
      transition: background 0.2s;
    }

    .profile-sidebar ul li a:hover {
      background: rgba(100, 160, 80, 0.15);
      color: var(--pale-gold);
      text-decoration: none;
    }

    .section-card {
      background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
      border: 1px solid rgba(100, 160, 80, 0.2);
      border-radius: var(--radius-lg);
      padding: 24px 28px;
      margin-bottom: 20px;
    }

    .section-card h3 {
      font-family: var(--font-display);
      color: var(--gold);
      font-size: 16px;
      margin-bottom: 16px;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(100, 160, 80, 0.2);
    }

    /* ── SEARCH BOX ── */
    .search-row {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .search-row input {
      flex: 1;
      min-width: 200px;
    }

    /* ── SEARCH RESULT ── */
    .search-result-box {
      margin-top: 16px;
      padding: 16px;
      background: rgba(0, 0, 0, 0.2);
      border-radius: var(--radius-md);
      border: 1px solid rgba(100, 160, 80, 0.15);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }

    .search-result-name {
      font-family: var(--font-mono);
      font-size: 14px;
      color: var(--lichen);
    }

    /* ── FRIENDS LIST ── */
    .friend-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid rgba(100, 160, 80, 0.1);
      flex-wrap: wrap;
      gap: 8px;
    }

    .friend-item:last-child {
      border-bottom: none;
    }

    .friend-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border: 2px solid rgba(100, 160, 80, 0.3);

      object-fit: cover;
      flex-shrink: 0;
    }

    .friend-name {
      font-family: var(--font-mono);
      font-size: 14px;
      color: var(--lichen);
      flex: 1;
      margin-left: 12px;
    }

    .no-friends {
      color: var(--text-muted);
      font-style: italic;
      font-size: 14px;
      text-align: center;
      padding: 16px 0;
    }

    .search-msg {
      margin-top: 12px;
      font-family: var(--font-mono);
      font-size: 13px;
      color: var(--text-muted);
      font-style: italic;
    }

    @media (max-width: 700px) {
      .profile-wrap {
        grid-template-columns: 1fr;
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
        <li><a href="mainPage.php">Home</a></li>
        <?php if (!isset($_SESSION['email'])): ?>
          <li><a href="index.php">Sign In</a></li>
        <?php else: ?>
          <li><a href="logout.php">Sign Out</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <div class="profile-wrap">

    <!-- SIDEBAR -->
    <aside class="profile-sidebar">
      <div class="avatar-wrap">
        <img src="<?= $avatarSrc ?>" width="110" height="110" alt="Avatar"
          style="object-fit: cover; border-radius: 50%; border: 3px solid var(--moss);">
      </div>
      <div class="blog-title"><?= htmlspecialchars($name) ?>'s Bog</div>
      <ul>
        <li><a href="profile.php?userID=<?= $profileUserID ?>">Profile</a></li>
        <li><a href="friendsPage.php">Friends</a></li>
        <li><a href="mainPage.php"><- Return to Toads</a></li>
      </ul>
    </aside>

    <!-- MAIN -->
    <main>

      <!-- SEARCH -->
      <div class="section-card">
        <h3>Find a Friend</h3>
        <form method="post">
          <div class="search-row">
            <input type="text" name="search_term" placeholder="Search by username or email..." required>
            <button type="submit" name="search" class="btn-toad">Search</button>
          </div>
        </form>

        <?php if ($searchMsg): ?>
          <p class="search-msg"><?= htmlspecialchars($searchMsg) ?></p>
        <?php endif; ?>

        <?php if ($searchResult):
          $alreadyFriends = false;
          if ($profileUserID) {
            $check = $conn->query("SELECT * FROM friends WHERE userID = $profileUserID AND friendID = {$searchResult['userID']}");
            $alreadyFriends = $check->num_rows > 0;
          }
          $isSelf = ($profileUserID === $searchResult['userID']);
          ?>
          <div class="search-result-box">
            <span class="search-result-name"><?= htmlspecialchars($searchResult['userName']) ?></span>
            <?php if ($isSelf): ?>
              <span style="font-family:var(--font-mono); font-size:12px; color:var(--text-muted);">That's you!</span>
            <?php elseif ($alreadyFriends): ?>
              <span style="font-family:var(--font-mono); font-size:12px; color:var(--text-muted);">Already friends</span>
            <?php else: ?>
              <form method="post" style="margin:0;">
                <input type="hidden" name="friendID" value="<?= $searchResult['userID'] ?>">
                <button type="submit" name="add_friend" class="btn-toad">+ Add Friend</button>
              </form>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- FRIENDS LIST -->
      <div class="section-card">
        <h3>Your Friends (<?= $friendsList ? $friendsList->num_rows : 0 ?>)</h3>

        <?php if ($friendsList && $friendsList->num_rows > 0):
          while ($f = $friendsList->fetch_assoc()):
            $initial = strtoupper(substr($f['userName'], 0, 1)); ?>
            <div class="friend-item">
              <div style="display:flex; align-items:center;">
                <?php
                $avatar = !empty($f['profilePic'])
                  ? htmlspecialchars($f['profilePic'])
                  : "https://californiaherps.com/frogs/images/apunctatusrivrs823.jpg";
                ?>

                <img class="friend-avatar" src="<?= $avatar ?>" alt="avatar"> <a class="friend-name"
                  href="profile.php?userID=<?= $f['userID'] ?>">
                  <?= htmlspecialchars($f['userName']) ?>
                </a>
              </div>
              <form method="post" style="margin:0;" onsubmit="return confirm('Remove this friend?')">
                <input type="hidden" name="friendID" value="<?= $f['userID'] ?>">
                <button type="submit" name="remove_friend" class="btn-toad" style="background:linear-gradient(135deg,#6b1f1f,#9b2b2b);
                                     border-color:#c84040; color:#ffcaca;
                                     padding:4px 12px; font-size:11px;">
                  Remove
                </button>
              </form>
            </div>
          <?php endwhile;
        else: ?>
          <p class="no-friends">No outsiders allowed</p>
        <?php endif; ?>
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