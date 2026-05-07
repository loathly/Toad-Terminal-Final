<?php
session_start();
include("connection.php");
include("functions.php");

$gameSql = "SELECT GameID, GameName FROM game";
$gameResult = $conn->query($gameSql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Leaderboard</title>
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
    <div class="page-hero">
        <h1>Leaderboard</h1>
        <p>Top frogs dominating the swamp</p>
    </div>

    <!-- CONTENT WRAP -->
    <div style="max-width:1000px; margin:0 auto; padding:40px 20px 80px;">

        <?php while ($game = $gameResult->fetch_assoc()):
            $gameID = $game["GameID"];
            $gameName = $game["GameName"];

            $scoreSql = "
        SELECT u.username, s.ScoreQT
        FROM ScoreLog s
        JOIN users u ON s.UserID = u.userID
        WHERE s.GameID = '$gameID'
        ORDER BY s.ScoreQT DESC
    ";

            $scoreResult = $conn->query($scoreSql);
            ?>

            <div class="tt-card mb-2" style="margin-bottom:30px;">

                <h2 style="margin-bottom:16px;">
                    <?= htmlspecialchars($gameName) ?>
                </h2>

                <table class="scores-table">
                    <thead>
                        <tr>
                            <th style="font-size: 14px;">#</th>
                            <th style="font-size: 14px;">Username</th>
                            <th style="font-size: 14px;">Score</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($scoreResult->num_rows == 0): ?>
                            <tr>
                                <td colspan="3" style="text-align:center; color:var(--text-muted);">
                                    No scores yet!
                                </td>
                            </tr>
                        <?php else:
                            $rank = 1;
                            while ($row = $scoreResult->fetch_assoc()): ?>
                                <tr class="<?= $rank <= 3 ? 'rank-' . $rank : '' ?>">
                                    <td><?= $rank++ ?></td>
                                    <td style="font-size: 12px;"><?= htmlspecialchars($row["username"]) ?></td>
                                    <td style="font-size: 12px;"><?= htmlspecialchars($row["ScoreQT"]) ?></td>
                                </tr>
                            <?php endwhile;
                        endif; ?>
                    </tbody>
                </table>

            </div>

        <?php endwhile; ?>

    </div>

    <!-- FOOTER -->
    <footer>
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

</body>

</html>