<?php
session_start();
include("connection.php");

/* -----------------------
   AUTH GUARD
------------------------ */
if (!isset($_SESSION['userID'])) {
    header("Location: index.php");
    exit;
}

$errors = [];
$success = false;

/* -----------------------
   HANDLE FORM SUBMIT
------------------------ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $userID = $_SESSION['userID'];

    // Validate
    if ($title === '') {
        $errors[] = "A title is required.";
    } elseif (strlen($title) > 150) {
        $errors[] = "Title must be 150 characters or fewer.";
    }

    if ($content === '') {
        $errors[] = "Post content cannot be empty.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO posts (userID, title, content, datePosted, likes, disLikes)
            VALUES (?, ?, ?, NOW(), 0, 0)
        ");
        $stmt->bind_param("iss", $userID, $title, $content);

        if ($stmt->execute()) {
            $newID = $stmt->insert_id;
            header("Location: viewPost.php?id=$newID");
            exit;
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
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

    <style>
        /* ── PAGE LAYOUT ── */
        .page-wrap {
            max-width: 800px;
            margin: 0 auto;
            padding: 48px 24px 80px;
        }

        /* ── PAGE HERO ── */
        .create-hero {
            text-align: center;
            padding: 48px 24px 36px;
            position: relative;
        }

        .create-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 30% 60%, rgba(45, 90, 39, 0.15) 0%, transparent 55%),
                radial-gradient(ellipse at 70% 30%, rgba(200, 130, 26, 0.07) 0%, transparent 55%);
            pointer-events: none;
        }

        .create-hero h1 {
            font-size: clamp(24px, 4vw, 40px);
            position: relative;
            margin-bottom: 8px;
        }

        .create-hero p {
            color: var(--text-muted);
            font-style: italic;
            font-size: 16px;
            position: relative;
        }

        /* ── FORM CARD ── */
        .form-card {
            background: linear-gradient(145deg, var(--bog-dark) 0%, var(--bog-mid) 100%);
            border: 1px solid rgba(100, 160, 80, 0.2);
            border-radius: var(--radius-lg);
            padding: 36px 40px;
            animation: fadeIn 0.5s ease forwards;
        }

        /* ── INPUTS ── */
        .field-group {
            margin-bottom: 24px;
        }

        .field-group label {
            margin-top: 0;
            margin-bottom: 8px;
        }

        .char-counter {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--text-muted);
            text-align: right;
            margin-top: 4px;
            transition: color 0.2s;
        }

        .char-counter.warn {
            color: var(--amber);
        }

        .char-counter.limit {
            color: #c84040;
        }

        input[type=text].post-title-input {
            font-family: var(--font-display);
            font-size: 1.05rem;
            letter-spacing: 0.02em;
            padding: 12px 16px;
        }

        textarea.post-body-input {
            min-height: 280px;
            font-size: 16px;
            line-height: 1.8;
            padding: 14px 16px;
        }

        /* ── TIPS PANEL ── */
        .tips-panel {
            background: linear-gradient(135deg, var(--pond) 0%, var(--bog-mid) 100%);
            border: 1px solid var(--lily);
            border-left: 4px solid var(--amber);
            border-radius: var(--radius-md);
            padding: 16px 20px;
            margin-bottom: 28px;
            position: relative;
        }

        .tips-panel::before {
            content: '🐸';
            position: absolute;
            top: -10px;
            left: 16px;
            font-size: 1.1rem;
        }

        .tips-panel p {
            color: var(--cream);
            font-size: 14px;
            font-style: italic;
            margin: 0;
        }

        /* ── ERRORS ── */
        .error-list {
            background: rgba(107, 31, 31, 0.3);
            border: 1px solid #c84040;
            border-left: 4px solid #c84040;
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 24px;
            list-style: none;
        }

        .error-list li {
            font-family: var(--font-mono);
            font-size: 13px;
            color: #ffcaca;
            padding: 3px 0;
        }

        .error-list li::before {
            content: '✖  ';
        }

        /* ── ACTION ROW ── */
        .action-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid rgba(100, 160, 80, 0.15);
        }

        .action-row .cancel-link {
            font-family: var(--font-mono);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .action-row .cancel-link:hover {
            color: var(--pale-gold);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 600px) {
            .form-card {
                padding: 24px 18px;
            }

            .page-wrap {
                padding: 24px 12px 60px;
            }

            .create-hero {
                padding: 32px 16px 24px;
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
                <?php endif; ?>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="aboutUs.php">About</a></li>
            </ul>
        </div>
    </nav>

    <!-- PAGE HERO -->
    <div class="create-hero">
        <h1>New Post</h1>
        <p>New toad who dis?</p>
    </div>

    <div class="page-wrap">

        <!-- ERRORS -->
        <?php if (!empty($errors)): ?>
            <ul class="error-list">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- FORM CARD -->
        <div class="form-card">
            <form method="post" id="postForm" novalidate>

                <!-- TITLE -->
                <div class="field-group">
                    <label for="title" style="font-size: 20px;">Post Title</label>
                    <input type="text" id="title" name="title" class="post-title-input" maxlength="150"
                        placeholder="Give your post a memorable title..."
                        value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required autocomplete="off"
                        style="font-size: 14px;">
                    <div class="char-counter" id="titleCounter">0 / 150</div>
                </div>

                <hr class="tt-divider">

                <!-- CONTENT -->
                <div class="field-group">
                    <label for="content" style="font-size: 20px;">Your Post</label>
                    <textarea id="content" name="content" class="post-body-input"
                        placeholder="Share your thoughts, stories, discoveries..." required
                        style="font-size: 14px;"><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
                </div>

                <!-- ACTIONS -->
                <div class="action-row">
                    <a href="Chatpage.php" class="cancel-link">← Cancel</a>
                    <button type="submit" class="btn-toad btn-toad-gold">
                        Publish Post
                    </button>
                </div>

            </form>
        </div><!-- /.form-card -->

    </div><!-- /.page-wrap -->

    <footer>
        <a href="aboutUs.php">About Us</a>
        &nbsp;|&nbsp; Toad Terminal
    </footer>

    <script>
        // Character counter for title
        const titleInput = document.getElementById('title');
        const titleCounter = document.getElementById('titleCounter');
        const MAX = 150;

        function updateCounter() {
            const len = titleInput.value.length;
            titleCounter.textContent = len + ' / ' + MAX;
            titleCounter.classList.remove('warn', 'limit');
            if (len >= MAX) titleCounter.classList.add('limit');
            else if (len >= 120) titleCounter.classList.add('warn');
        }

        titleInput.addEventListener('input', updateCounter);
        updateCounter(); // run on load in case of back-button prefill

        // Client-side guard before submit
        document.getElementById('postForm').addEventListener('submit', function (e) {
            const title = titleInput.value.trim();
            const content = document.getElementById('content').value.trim();
            if (!title || !content) {
                e.preventDefault();
                alert('Please fill in both the title and the post content.');
            }
        });
    </script>

</body>

</html>