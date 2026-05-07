<?php
session_start();

include("connection.php");

$postID = (int) $_GET['id'];

/* -----------------------
   LIKE / DISLIKE ACTIONS
------------------------ */
if (isset($_POST['like'])) {
    $conn->query("UPDATE posts SET likes = likes + 1 WHERE postID = $postID");
    header("Location: viewPost.php?id=$postID");
    exit;
}

if (isset($_POST['dislike'])) {
    $conn->query("UPDATE posts SET disLikes = disLikes + 1 WHERE postID = $postID");
    header("Location: viewPost.php?id=$postID");
    exit;
}

/* -----------------------
   ADD COMMENT
------------------------ */
if (isset($_POST['submit_comment'])) {
    $comment = $_POST['comment'];
    $userID = $_SESSION['userID'];

    $stmt = $conn->prepare("
        INSERT INTO comments (postID, userID, comment)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iis", $postID, $userID, $comment);
    $stmt->execute();

    header("Location: viewPost.php?id=$postID");
    exit;
}

// delete comment
if (isset($_POST['delete_comment'])) {
    $commentID = (int) $_POST['commentID'];
    $loggedInUserID = $_SESSION['userID'] ?? null;

    // Get comment owner
    $stmt = $conn->prepare("SELECT userID FROM comments WHERE commentID = ?");
    $stmt->bind_param("i", $commentID);
    $stmt->execute();
    $result = $stmt->get_result();
    $comment = $result->fetch_assoc();

    if (
        $comment &&
        (
            (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) ||
            ($loggedInUserID && $loggedInUserID == $comment['userID'])
        )
    ) {
        $stmt = $conn->prepare("DELETE FROM comments WHERE commentID = ?");
        $stmt->bind_param("i", $commentID);
        $stmt->execute();
    }

    header("Location: viewPost.php?id=$postID");
    exit;
}

/* -----------------------
   GET POST (with profilePic)
------------------------ */
$sql = "SELECT p.*, u.userID AS authorID, u.userName, u.profilePic
        FROM posts p
        JOIN users u ON p.userID = u.userID
        WHERE p.postID = $postID";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Post not found");
}

$post = $result->fetch_assoc();

/* -----------------------
   GET COMMENT COUNT
------------------------ */
$countResult = $conn->query("SELECT COUNT(*) AS cnt FROM comments WHERE postID = $postID");
$commentCount = $countResult ? $countResult->fetch_assoc()['cnt'] : 0;

$defaultPic = "https://californiaherps.com/frogs/images/apunctatusrivrs823.jpg";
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

<style>
    /* ── PAGE LAYOUT ── */
    .page-wrap {
        max-width: 860px;
        margin: 0 auto;
        padding: 36px 24px 80px;
    }

    /* ── POST CARD ── */
    .post-card {
        background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
        border: 1px solid rgba(100, 160, 80, 0.2);
        border-radius: var(--radius-lg);
        padding: 32px 36px;
        margin-bottom: 24px;
        animation: fadeIn 0.5s ease forwards;
    }

    .post-title {
        font-size: clamp(22px, 4vw, 36px);
        margin-bottom: 12px;
    }

    /* ── POST META (author row) ── */
    .post-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 4px;
    }

    .post-meta-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 2px solid var(--moss);
        object-fit: cover;
        flex-shrink: 0;
    }

    .post-meta-author {
        font-family: var(--font-mono);
        font-size: 13px;
        color: var(--lichen);
        font-weight: 600;
        text-decoration: none;
    }

    .post-meta-author:hover {
        color: var(--pale-gold);
        text-decoration: none;
    }

    .post-meta-sep,
    .post-meta-date {
        font-family: var(--font-mono);
        font-size: 12px;
        color: var(--text-muted);
    }

    /* ── SECTION CARDS ── */
    .section-card {
        background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
        border: 1px solid rgba(100, 160, 80, 0.2);
        border-radius: var(--radius-lg);
        padding: 28px 36px;
        margin-bottom: 20px;
    }

    .section-card h3 {
        font-size: 16px;
        margin-bottom: 20px;
    }

    /* ── LIKE BAR ── */
    .like-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 8px;
    }

    .like-count {
        font-family: var(--font-mono);
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .like-count strong {
        color: var(--text-main);
    }

    /* ── COMMENT BLOCKS ── */
    .comment-block {
        display: flex;
        gap: 14px;
        padding: 18px 0;
        border-bottom: 1px solid rgba(100, 160, 80, 0.1);
    }

    .comment-block:last-child {
        border-bottom: none;
    }

    /* Real profile pic avatar */
    .comment-avatar-img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid rgba(100, 160, 80, 0.3);
        object-fit: cover;
        flex-shrink: 0;
    }

    /* Fallback initials avatar (used if no pic) */
    .comment-avatar-initials {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--bog-green), var(--moss));
        border: 2px solid rgba(100, 160, 80, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: var(--font-mono);
        font-size: 14px;
        color: var(--lichen);
        flex-shrink: 0;
        text-transform: uppercase;
    }

    .comment-body {
        flex: 1;
    }

    .comment-author-line {
        display: flex;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 4px;
        flex-wrap: wrap;
    }

    .comment-author {
        font-family: var(--font-mono);
        font-size: 13px;
        color: var(--lichen);
        text-decoration: none;
    }

    .comment-author:hover {
        color: var(--pale-gold);
        text-decoration: none;
    }

    .comment-date {
        font-family: var(--font-mono);
        font-size: 11px;
        color: var(--text-muted);
    }

    .comment-text {
        color: var(--cream);
        font-size: 15.5px;
        line-height: 1.7;
    }

    .no-comments {
        color: var(--text-muted);
        font-style: italic;
        font-size: 15px;
        text-align: center;
        padding: 20px 0;
    }

    /* ── DANGER BUTTON ── */
    .btn-toad-danger {
        background: linear-gradient(135deg, #6b1f1f 0%, #9b2b2b 100%);
        border-color: #c84040;
        color: #ffcaca;
    }

    .btn-toad-danger:hover {
        background: linear-gradient(135deg, #9b2b2b 0%, #c84040 100%);
        color: #fff;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 600px) {

        .post-card,
        .section-card {
            padding: 20px 16px;
        }

        .page-wrap {
            padding: 20px 12px 60px;
        }
    }
</style>

<body>

    <!-- NAVBAR -->
    <nav class="tt-navbar">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;">
            <a href="mainPage.php" class="brand">
                <span class="brand-text">Toad Terminal</span>
            </a>
            <ul class="tt-nav-links">
                <?php if (!isset($_SESSION['userID'])): ?>
                    <li><a href="index.php">Sign In</a></li>
                <?php else: ?>
                    <li><a href="logout.php">Sign Out</a></li>
                <?php endif; ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="aboutUs.php">About</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-wrap">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <a href="Chatpage.php" class="btn-toad">&larr; Back</a>
        </div>

        <!-- ── POST CARD ── -->
        <div class="post-card fade-in">

            <h1 class="post-title"><?= htmlspecialchars($post['title']) ?></h1>

            <!-- Author row with profile picture -->
            <div class="post-meta">
                <?php
                $authorAvatar = !empty($post['profilePic']) ? htmlspecialchars($post['profilePic']) : $defaultPic;
                $authorName = htmlspecialchars($post['userName']);
                $authorURL = "profile.php?userID=" . (int) $post['authorID'];
                ?>
                <a href="<?= $authorURL ?>">
                    <?php
                    $authorAvatar = !empty($post['profilePic'])
                        ? htmlspecialchars($post['profilePic'])
                        : $defaultPic;
                    ?>

                    <img class="post-meta-avatar" src="<?= $authorAvatar ?>" alt="<?= $authorName ?>">
                </a>
                <a href="<?= $authorURL ?>" class="post-meta-author"><?= $authorName ?></a>
                <span class="post-meta-sep">|</span>
                <span class="post-meta-date"><?= date("F j, Y", strtotime($post['datePosted'])) ?></span>
            </div>

            <hr class="tt-divider">

            <div style="font-size:17px; line-height:1.8; color:var(--cream);">
                <?= nl2br(htmlspecialchars($post['content'])) ?>
            </div>

            <hr class="tt-divider">

            <!-- LIKE / DISLIKE -->
            <form method="post">
                <div class="like-bar">
                    <button type="submit" name="like" class="btn-toad">Ribbit</button>
                    <button type="submit" name="dislike" class="btn-toad btn-toad-danger">Croak</button>
                    <span class="like-count">Ribbits <strong><?= (int) $post['likes'] ?></strong></span>
                    <span class="like-count">Croaks <strong><?= (int) $post['disLikes'] ?></strong></span>
                </div>
            </form>

        </div><!-- /.post-card -->


        <!-- ── COMMENT FORM ── -->
        <?php if (isset($_SESSION['userID'])): ?>
            <div class="section-card">
                <h3>Leave a Comment</h3>
                <form method="post">
                    <textarea id="comment" name="comment" required placeholder="Share your thoughts with the swamp..."
                        style="font-size:14px;"></textarea>
                    <div style="margin-top:14px;">
                        <button type="submit" name="submit_comment" class="btn-toad btn-toad-gold">
                            Post Comment
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="section-card" style="text-align:center;">
                <p style="color:var(--text-muted); font-style:italic; margin-bottom:12px;">
                    Sign in to join the conversation.
                </p>
                <a href="index.php" class="btn-toad btn-toad-gold">Sign In</a>
            </div>
        <?php endif; ?>


        <!-- ── COMMENTS ── -->
        <div class="section-card">
            <h3>
                Comments
                <span style="font-family:var(--font-mono);font-size:13px;color:var(--text-muted);font-weight:400;">
                    (<?= $commentCount ?>)
                </span>
            </h3>

            <?php
            // Fetch comments WITH profilePic and userID for linking
            $sql = "SELECT c.*, u.userID AS commenterID, u.userName, u.profilePic
                    FROM comments c
                    JOIN users u ON c.userID = u.userID
                    WHERE c.postID = $postID
                    ORDER BY c.datePosted DESC";

            $comments = $conn->query($sql);

            if ($comments && $comments->num_rows > 0):
                while ($c = $comments->fetch_assoc()):
                    $commenterURL = "profile.php?userID=" . (int) $c['commenterID'];
                    $commenterName = htmlspecialchars($c['userName']);
                    $commenterAvatar = !empty($c['profilePic'])
                        ? htmlspecialchars($c['profilePic'])
                        : $defaultPic;
                    ?>
                    <div class="comment-block">

                        <!-- Avatar: real pic if available, else initials -->
                        <a href="<?= $commenterURL ?>">
                            <?php if (!empty($c['profilePic'])): ?>
                                <img class="comment-avatar-img" src="<?= $commenterAvatar ?>" alt="<?= $commenterName ?>"
                                    onerror="this.src='<?= $defaultPic ?>'">
                            <?php else: ?>
                                <?php
                                $words = explode(' ', trim($c['userName']));
                                $initials = strtoupper(substr($words[0], 0, 1));
                                if (count($words) > 1)
                                    $initials .= strtoupper(substr($words[1], 0, 1));
                                ?>
                                <div class="comment-avatar-initials"><?= htmlspecialchars($initials) ?></div>
                            <?php endif; ?>
                        </a>

                        <div class="comment-body">
                            <div class="comment-author-line">
                                <a href="<?= $commenterURL ?>" class="comment-author"><?= $commenterName ?></a>
                                <span class="comment-date">
                                    <?= date("F j, Y", strtotime($c['datePosted'])) ?>
                                </span>

                                <?php
                                $loggedInUserID = $_SESSION['userID'] ?? null;

                                if (
                                    (isset($_SESSION['admin']) && $_SESSION['admin'] == 1) ||
                                    ($loggedInUserID && $loggedInUserID == $c['commenterID'])
                                ): ?>
                                    <form method="post" style="display:inline; margin-left:auto;"
                                        onsubmit="return confirm('Delete this comment?')">
                                        <input type="hidden" name="commentID" value="<?= $c['commentID'] ?>">
                                        <button type="submit" name="delete_comment" class="btn-toad btn-toad-danger"
                                            style="padding:2px 10px; font-size:11px;">
                                            Delete
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <p class="comment-text"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                ?>
                <p class="no-comments">No outsiders allowed</p>
            <?php endif; ?>

        </div><!-- /.section-card -->

    </div><!-- /.page-wrap -->

    <footer>
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

</body>

</html>