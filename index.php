<?php
session_start();

include("connection.php");
include("functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $type = $_POST['type'] ?? '';

  /* ---------------- LOGIN ---------------- */
  if ($type == "login") {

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

          $_SESSION['email'] = $user['email'];
          $_SESSION['userID'] = $user['userID'];

          header("Location: mainPage.php");
          exit;

        } else {
          $error = "Wrong email or password.";
        }

      } else {
        $error = "Wrong email or password.";
      }
    }
  }

  /* ---------------- SIGNUP ---------------- */
  if ($type == "signup") {

    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $pass1 = $_POST['password'] ?? '';
    $pass2 = $_POST['confirmPassword'] ?? '';

    // empty check
    if (empty($email) || empty($username) || empty($pass1) || empty($pass2)) {
      $error = "Please fill in all fields.";
    }

    // email validation
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = "Invalid email format.";
    }

    // password match
    else if ($pass1 !== $pass2) {
      $error = "Passwords do not match.";
    } else {
      // check username uniqueness
      $stmt = $conn->prepare("SELECT userID FROM users WHERE username = ? LIMIT 1");
      $stmt->bind_param("s", $username);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
        $error = "Username already taken.";
      } else {

        $hashed = password_hash($pass1, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (email, username, password, admin) VALUES (?, ?, ?, 0)");
        $stmt->bind_param("sss", $email, $username, $hashed);

        if ($stmt->execute()) {
          header("Location: index.php");
          exit;
        } else {
          $error = "Something went wrong. Try again.";
        }
      }
    }
  }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Sign In Toad Terminal</title>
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

    .sign-in-bg {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 16px 80px;
      background-image:
        radial-gradient(ellipse at 15% 50%, rgba(45, 90, 39, 0.18) 0%, transparent 55%),
        radial-gradient(ellipse at 85% 30%, rgba(107, 79, 42, 0.12) 0%, transparent 50%);
    }

    .sign-panel {
      width: 100%;
      max-width: 460px;
    }

    .tab-toggle {
      display: flex;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 50px;
      padding: 4px;
      margin-bottom: 28px;
    }

    .tab-toggle button {
      flex: 1;
      padding: 9px;
      border: none;
      border-radius: 50px;
      background: transparent;
      color: var(--text-muted);
      font-family: var(--font-mono);
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      cursor: pointer;
      transition: all 0.2s;
    }

    .tab-toggle button.active {
      background: var(--bog-green);
      color: var(--pale-gold);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    .form-section {
      display: none;
    }

    .form-section.active {
      display: block;
      animation: fadeIn 0.3s ease;
    }

    .brand-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .brand-header .toad-big {
      font-size: 45px;
      display: block;
      animation: toadbob 2.5s ease-in-out infinite;
      margin-bottom: 8px;
    }

    .brand-header h2 {
      font-size: 28px;
      margin-bottom: 4px;
    }

    .brand-header p {
      color: var(--text-muted);
      font-size: 17.5px;
      font-style: italic;
    }

    label {
      font-size: 10px;
    }

    #login-email {
      font-size: 12px;
    }

    #login-pass {
      font-size: 12px;
    }

    .error-box {
      background: rgba(107, 31, 31, 0.3);
      border: 1px solid #c84040;
      border-left: 4px solid #c84040;
      border-radius: 8px;
      padding: 12px 16px;
      margin-bottom: 18px;
      font-family: var(--font-mono);
      font-size: 12px;
      color: #ffcaca;
    }

    .error-box::before {
      content: "X ";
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
        <li><a href="aboutUs.php">About</a></li>
        <li><a href="adminPage.php">Admin</a></li>
      </ul>
    </div>
  </nav>

  <div class="sign-in-bg">
    <div class="sign-panel">

      <!-- Branding -->
      <div class="brand-header">
        <h2>Toad Terminal</h2>
        <p>Hop in the mud we got all type of toads</p>
      </div>

      <!-- Form Card -->
      <div class="tt-form-wrap" style="margin:0;">
        <?php if (!empty($error)): ?>
          <div class="error-box">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <!-- Tab Toggle -->
        <div class="tab-toggle">
          <button class="active" onclick="showTab('login', this)">Sign In</button>
          <button id="registerButton" onclick="showTab('signup', this)">Register</button>
        </div>

        <!-- LOGIN -->
        <div id="login" class="form-section active">
          <form method="post">
            <input type="hidden" name="type" value="login">
            <label style="font-size: 12px;">Email Address</label>
            <input type="text" name="email" placeholder="ribbit@swamp.net">

            <label style="font-size: 12px;">Password</label>
            <input type="password" name="password" placeholder="••••••••">


            <button type="submit" class="btn-toad btn-toad-gold btn-toad-full">
              Enter the Swamp →
            </button>


          </form>
        </div>

        <!-- SIGN UP -->
        <div id="signup" class="form-section">
          <form method="post">
            <input type="hidden" name="type" value="signup">
            <label style="font-size: 12px;">Username</label>
            <input type="text" name="username" placeholder="Toadface">

            <label style="font-size: 12px;">Email Address</label>
            <input type="text" name="email" placeholder="ribbit@swamp.net">

            <label style="font-size: 12px;">Password</label>
            <input type="password" name="password" placeholder="Password">

            <label style="font-size: 12px;">Confirm Password</label>
            <input type="password" name="confirmPassword" placeholder="Repeat password">

            <button type="submit" class="btn-toad btn-toad-gold btn-toad-full">
              Join the Swamp →
            </button>


            <p
              style="text-align:center; margin-top:18px; color:var(--text-muted); font-size:0.82rem; font-style:italic;">
              By registering you agree to croak responsibly
            </p>
          </form>
        </div>
      </div>

    </div>

  </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

  <script>
    function showTab(id, btn) {
      document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
      document.querySelectorAll('.tab-toggle button').forEach(b => b.classList.remove('active'));
      document.getElementById(id).classList.add('active');
      btn.classList.add('active');
    }




  </script>
</body>

</html>