<?php
session_start();
include("connection.php");

$error = '';

/* -----------------------
   HANDLE LOGIN SUBMIT
------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if (empty($email) || empty($password)) {
    $error = "Please fill in all fields.";
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
      $user = $result->fetch_assoc();

      if (password_verify($password, $user['password'])) {

        if ((int) $user['admin'] === 1) {
          // Admin confirmed — set session flags
          $_SESSION['email'] = $user['email'];
          $_SESSION['userID'] = $user['userID'];
          $_SESSION['admin'] = (int) $user['admin'];

          header("Location: mainPage.php");
          exit;
        } else {
          // Valid user but not an admin
          $error = "Access denied. This account does not have admin privileges.";
        }

      } else {
        $error = "Wrong email or password.";
      }
    } else {
      $error = "Wrong email or password.";
    }
  }
}

/* -----------------------
   ALREADY LOGGED IN AS ADMIN?
------------------------ */
if (isset($_SESSION['admin']) && $_SESSION['admin'] === 1) {
  header("Location: mainPage.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Sign In — Toad Terminal</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="updStyle.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .admin-bg {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 16px 80px;
      background-image:
        radial-gradient(ellipse at 20% 60%, rgba(107, 79, 42, 0.14) 0%, transparent 55%),
        radial-gradient(ellipse at 80% 30%, rgba(200, 130, 26, 0.08) 0%, transparent 50%);
    }

    /* ── BADGE ── */
    .admin-badge {
      display: inline-block;
      background: linear-gradient(135deg, var(--mud), var(--amber));
      color: var(--bog-deep);
      font-family: var(--font-mono);
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      padding: 4px 16px;
      border-radius: var(--radius-pill);
      font-weight: bold;
      margin-bottom: 14px;
    }

    /* ── WARNING BAR ── */
    .warning-bar {
      background: rgba(200, 106, 42, 0.12);
      border: 1px solid rgba(200, 106, 42, 0.3);
      border-radius: var(--radius-sm);
      padding: 10px 16px;
      font-family: var(--font-mono);
      font-size: 12px;
      color: var(--wart-orange);
      margin-bottom: 24px;
      text-align: center;
      letter-spacing: 0.04em;
    }

    /* ── ERROR BOX ── */
    .error-box {
      background: rgba(107, 31, 31, 0.3);
      border: 1px solid #c84040;
      border-left: 4px solid #c84040;
      border-radius: var(--radius-sm);
      padding: 12px 16px;
      margin-bottom: 20px;
      font-family: var(--font-mono);
      font-size: 12px;
      color: #ffcaca;
      letter-spacing: 0.03em;
    }

    .error-box::before {
      content: 'X  ';
    }

    /* ── LOCK ICON ── */
    .lock-wrap {
      font-size: 36px;
      display: block;
      margin-bottom: 10px;
      filter: drop-shadow(0 0 8px rgba(200, 130, 26, 0.35));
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
        <li><a href="index.php">Sign In</a></li>
        <li><a href="aboutUs.html">About</a></li>
      </ul>
    </div>
  </nav>

  <div class="admin-bg">
    <div style="width:100%; max-width:440px;">

      <!-- HEADER -->
      <div style="text-align:center; margin-bottom:28px;">
        <h2 style="font-size:28px; margin-bottom:6px;">Control Room</h2>
        <p style="color:var(--text-muted); font-style:italic; font-size:15px;">
          Authorized toads only
        </p>
      </div>

      <!-- FORM CARD -->
      <div class="tt-form-wrap" style="margin:0;" id="formCard">



        <!-- ERROR -->
        <?php if ($error): ?>
          <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" id="adminForm">

          <label for="admin-email" style="font-size: 12px;">Admin Email</label>
          <input type="text" id="admin-email" name="email" placeholder="admin@toadterminal.net"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="username" style="font-size:13px;">

          <label for="admin-pass" style="font-size: 12px;">Admin Password</label>
          <input type="password" id="admin-pass" name="password" placeholder="••••••••••••"
            autocomplete="current-password" style="font-size:13px;">

          <button type="submit" class="btn-toad btn-toad-gold btn-toad-full" style="margin-top:24px;">
            Access Admin Panel →
          </button>

        </form>

      </div><!-- /.tt-form-wrap -->

    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

</body>

</html>