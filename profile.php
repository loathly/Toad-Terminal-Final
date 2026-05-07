<?php
session_start();
include("connection.php");

$name = "Guest";
$profileUserID = null;
$profilePic = null;

// If clicking a friend → use their ID
if (isset($_GET['userID'])) {
  $profileUserID = (int) $_GET['userID'];

  $stmt = $conn->prepare("SELECT userName, profilePic FROM users WHERE userID = ? LIMIT 1");
  $stmt->bind_param("i", $profileUserID);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    $name = $row['userName'];
    $profilePic = $row['profilePic'];
  }
}
// Otherwise → logged-in user
elseif (isset($_SESSION['email'])) {
  $email = $_SESSION['email'];

  $stmt = $conn->prepare("SELECT userID, userName, profilePic FROM users WHERE email = ? LIMIT 1");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    $name = $row['userName'];
    $profileUserID = $row['userID'];
    $profilePic = $row['profilePic'];
  }
}

// ── Handle profile picture upload ──────────────────────────────────────────
$uploadError = "";
$uploadSuccess = "";

// Only the logged-in user can change their own picture
$isOwnProfile = isset($_SESSION['email']) && (!isset($_GET['userID']) ||
  (isset($_GET['userID']) && (int) $_GET['userID'] === $profileUserID &&
    isset($profileUserID)));

// Re-check: is the viewer the owner?
$viewerID = null;
if (isset($_SESSION['email'])) {
  $stmt2 = $conn->prepare("SELECT userID FROM users WHERE email = ? LIMIT 1");
  $stmt2->bind_param("s", $_SESSION['email']);
  $stmt2->execute();
  $r2 = $stmt2->get_result()->fetch_assoc();
  if ($r2)
    $viewerID = (int) $r2['userID'];
}
$isOwnProfile = ($viewerID !== null && $viewerID === $profileUserID);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profilePicFile']) && $isOwnProfile) {
  $file = $_FILES['profilePicFile'];

  if ($file['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
      $uploadError = "Only JPG, PNG, GIF, and WEBP images are allowed.";
    } elseif ($file['size'] > 2 * 1024 * 1024) {
      $uploadError = "Image must be under 2 MB.";
    } else {
      $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
      $newFilename = "user_{$profileUserID}_" . time() . "." . strtolower($ext);
      $uploadDir = __DIR__ . "/uploads/profile_pics/";
      $destPath = $uploadDir . $newFilename;

      if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
      }

      if (move_uploaded_file($file['tmp_name'], $destPath)) {
        // Delete old pic if it exists and isn't the default
        if ($profilePic && file_exists(__DIR__ . "/" . $profilePic)) {
          unlink(__DIR__ . "/" . $profilePic);
        }

        $newPicPath = "uploads/profile_pics/" . $newFilename;
        $stmt3 = $conn->prepare("UPDATE users SET profilePic = ? WHERE userID = ?");
        $stmt3->bind_param("si", $newPicPath, $profileUserID);
        $stmt3->execute();

        $profilePic = $newPicPath;
        if (isset($_SESSION['profilePic']) && empty($_GET['userID'])) {
          $profilePic = $_SESSION['profilePic'];
        }
        $uploadSuccess = "Profile picture updated!";
      } else {
        $uploadError = "Upload failed. Check folder permissions.";
      }
    }
  } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadError = "Upload error (code " . $file['error'] . ").";
  }
}

$defaultPic = "https://californiaherps.com/frogs/images/apunctatusrivrs823.jpg";
if (!empty($profilePic)) {
  $avatarSrc = htmlspecialchars($profilePic);
} else {
  $avatarSrc = $defaultPic;
} ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Profile - Toad Terminal</title>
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

    /* ── Avatar wrapper ── */
    .avatar-wrap {
      position: relative;
      display: inline-block;
      margin-bottom: 0px;
    }

    .avatar-wrap img {
      border-radius: 50%;
      border: 3px solid var(--moss);
      display: block;
      width: 110px;
      height: 110px;
      object-fit: cover;
    }

    /* Camera overlay — only shown on own profile */
    .avatar-edit-btn {
      position: absolute;
      bottom: 4px;
      right: 4px;
      background: var(--bog-dark, #1a2a14);
      border: 2px solid var(--moss, #4a8c3f);
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 15px;
      transition: background 0.2s, transform 0.15s;
      line-height: 1;
    }

    .avatar-edit-btn:hover {
      background: rgba(100, 160, 80, 0.3);
      transform: scale(1.1);
    }

    /* Hidden real file input */
    #picFileInput {
      display: none;
    }

    /* Upload form feedback */
    .upload-feedback {
      font-family: var(--font-mono);
      font-size: 12px;
      margin-top: 8px;
      min-height: 18px;
    }

    .upload-feedback.error {
      color: #e07070;
    }

    .upload-feedback.success {
      color: #7ec87e;
    }

    /* Save button (hidden until file chosen) */
    #savePicBtn {
      display: none;
      margin-top: 10px;
      font-family: var(--font-mono);
      font-size: 12px;
      padding: 5px 14px;
      border-radius: var(--radius-md, 6px);
      background: rgba(100, 160, 80, 0.2);
      border: 1px solid var(--moss, #4a8c3f);
      color: var(--lichen, #c8e6c9);
      cursor: pointer;
      transition: background 0.2s;
    }

    #savePicBtn:hover {
      background: rgba(100, 160, 80, 0.35);
    }

    .profile-sidebar .blog-title {
      font-family: var(--font-display);
      font-size: 18px;
      color: var(--gold);
      margin-bottom: 20px;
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
      font-size: 18px;
      margin-bottom: 16px;
      padding-bottom: 10px;
      border-bottom: 1px solid rgba(100, 160, 80, 0.2);
    }

    .profile-post-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid rgba(100, 160, 80, 0.1);
      flex-wrap: wrap;
      gap: 8px;
    }

    .profile-post-item:last-child {
      border-bottom: none;
    }

    .profile-post-title {
      font-family: var(--font-mono);
      font-size: 16px;
      color: var(--lichen);
    }

    .profile-post-title:hover {
      color: var(--pale-gold);
      text-decoration: none;
    }

    .profile-post-date {
      font-family: var(--font-mono);
      font-size: 11px;
      color: var(--text-muted);
      margin-top: 3px;
    }

    .no-posts {
      color: var(--text-muted);
      font-style: italic;
      font-size: 14px;
      text-align: center;
      padding: 16px 0;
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

      <form method="POST" enctype="multipart/form-data" id="picForm">
        <div class="avatar-wrap">
          <img id="avatarPreview" src="<?= !empty($profilePic) ? htmlspecialchars($profilePic) : $defaultPic ?>"
            width="110" height="110" alt="Avatar">

          <?php if ($isOwnProfile): ?>
            <span class="avatar-edit-btn" onclick="document.getElementById('picFileInput').click()">PIC</span>
            <input type="file" name="profilePicFile" id="picFileInput" accept="image/jpeg,image/png,image/gif,image/webp">
          <?php endif; ?>
        </div>

        <?php if ($isOwnProfile): ?>
          <div class="upload-feedback">
            <?php if ($uploadError): ?>
              <span class="error"><?= htmlspecialchars($uploadError) ?></span>
            <?php elseif ($uploadSuccess): ?>
              <span class="success"><?= htmlspecialchars($uploadSuccess) ?></span>
            <?php endif; ?>
          </div>

          <button type="submit" id="savePicBtn">Save picture</button>
        <?php endif; ?>
      </form>

      <div class="blog-title">
        <?= htmlspecialchars($name) ?>'s Bog
      </div>

      <ul>
        <li><a href="profile.php?userID=<?= $profileUserID ?>">Profile</a></li>
        <li><a href="friendsPage.php">Friends</a></li>
        <li><a href="mainPage.php"><- Return to Toads</a></li>
      </ul>

    </aside>

    <!-- MAIN -->
    <main>
      <div class="section-card">
        <h3>Posts by <?= htmlspecialchars($name) ?></h3>

        <?php if ($profileUserID):
          $postResult = $conn->query("
            SELECT postID, title, content, datePosted, likes, disLikes
            FROM posts
            WHERE userID = $profileUserID
            ORDER BY datePosted DESC
          ");

          if ($postResult && $postResult->num_rows > 0):
            while ($p = $postResult->fetch_assoc()): ?>
              <div class="profile-post-item">
                <div>
                  <a href="viewPost.php?id=<?= $p['postID'] ?>" class="profile-post-title">
                    <?= htmlspecialchars($p['title']) ?>
                  </a>
                  <div class="profile-post-date">
                    <?= date("F j, Y", strtotime($p['datePosted'])) ?>
                  </div>
                  <div style="font-family:var(--font-body); font-size:14px; color:var(--cream);
                    line-height:1.6; margin-top:8px;">
                    <?= nl2br(htmlspecialchars($p['content'])) ?>
                  </div>
                </div>
                <div style="font-family:var(--font-mono); font-size:12px; color:var(--text-muted);
                  display:flex; gap:12px; align-self:flex-start;">
                  <span>Ribbits <?= (int) $p['likes'] ?></span>
                  <span>Croaks <?= (int) $p['disLikes'] ?></span>
                </div>
              </div>
            <?php endwhile;
          else: ?>
            <p class="no-posts">No posts yet the bog is silent</p>
          <?php endif;
        else: ?>
          <p class="no-posts">Sign in to see your posts.</p>
        <?php endif; ?>

      </div>
    </main>

  </div>

  <!-- FOOTER -->
  <footer class="fixed">
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

  <script>
    // Live preview + show Save button when a file is chosen
    const fileInput = document.getElementById('picFileInput');
    const preview = document.getElementById('avatarPreview');
    const saveBtn = document.getElementById('savePicBtn');
    const feedback = document.getElementById('picFeedback');

    if (fileInput) {
      fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        // Basic client-side type check
        const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowed.includes(file.type)) {
          if (feedback) { feedback.textContent = 'Only JPG, PNG, GIF, WEBP allowed.'; feedback.className = 'upload-feedback error'; }
          this.value = '';
          return;
        }
        if (file.size > 2 * 1024 * 1024) {
          if (feedback) { feedback.textContent = 'Image must be under 2 MB.'; feedback.className = 'upload-feedback error'; }
          this.value = '';
          return;
        }

        // Show preview instantly
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; };
        reader.readAsDataURL(file);

        // Reveal Save button
        if (saveBtn) saveBtn.style.display = 'inline-block';
        if (feedback) { feedback.textContent = ''; feedback.className = 'upload-feedback'; }
      });
    }
  </script>

</body>

</html>