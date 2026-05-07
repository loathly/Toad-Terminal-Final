<?php
session_start();
include("connection.php");

// Handle delete request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["deleteUserID"])) {
  $deleteID = $_POST["deleteUserID"];
  $conn->query("DELETE FROM ScoreLog WHERE UserID = '$deleteID'");
  $conn->query("DELETE FROM users WHERE userID = '$deleteID'");
}

$name = "Guest";
$admin = null;

if (isset($_SESSION['email'])) {
  $email = $_SESSION['email'];
  $query = "SELECT userName, email, admin FROM users WHERE email = '$email' LIMIT 1";
  $result = mysqli_query($conn, $query);
  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = $row['userName'];
    $admin = $row['admin'];
  }
}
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
        <li><a href="mainPage.php">Home</a></li>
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
    <h1>Admin Control Panel</h1>
  </div>

  <!-- CONTENT -->
  <div style="max-width:1000px; margin:40px auto; padding:0 20px;">

    <?php if ($admin == 1): ?>

      <?php
      $userList = $conn->query("SELECT userID, username, email, admin FROM users");
      ?>

      <div class="tt-card fade-in">

        <h2 style="margin-bottom:20px;">User List</h2>

        <?php if ($userList && $userList->num_rows > 0): ?>

          <table class="scores-table">
            <thead>
              <tr>
                <th style="font-size: 14px;">#</th>
                <th style="font-size: 14px;">Username</th>
                <th style="font-size: 14px;">Email</th>
                <th style="font-size: 14px;">Admin</th>
                <th style="font-size: 14px;">Action</th>
              </tr>
            </thead>

            <tbody>
              <?php
              $rank = 1;
              while ($row = $userList->fetch_assoc()):
                ?>
                <tr>
                  <td style="font-size: 12px;"><?= $rank++ ?></td>
                  <td style="font-size: 12px;"><?= htmlspecialchars($row["username"]) ?></td>
                  <td style="font-size: 12px;"><?= htmlspecialchars($row["email"]) ?></td>
                  <td style="font-size: 12px;"><?= $row["admin"] ? "Yes" : "No" ?></td>
                  <td>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="deleteUserID" value="<?= $row['userID']; ?>">
                      <button type="submit" onclick="return confirm('Delete <?= htmlspecialchars($row['username']); ?>?')"
                        class="btn-toad btn-toad-danger btn-toad-sm">
                        Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            </tbody>

          </table>

        <?php else: ?>
          <p class="text-muted-toad">No users found.</p>
        <?php endif; ?>

      </div>

    <?php else: ?>

      <div class="tt-card text-center">
        <h3>Access Denied</h3>
        <p class="text-muted-toad">You must be an admin to view this page.</p>
      </div>

    <?php endif; ?>

  </div>

  <!-- FOOTER -->
  <footer class="fixed">
    <a href="aboutUs.php">About Us</a>
    &nbsp;|&nbsp; Toad Terminal
  </footer>

</body>

</html>