<?php
session_start();
include("connection.php");

if (isset($_POST['postID'])) {
    $postID = (int) $_POST['postID'];
    $userID = $_SESSION['userID'] ?? null;
    $admin  = $_SESSION['admin'] ?? 0;

    // Get post owner
    $stmt = $conn->prepare("SELECT userID FROM posts WHERE postID = ?");
    $stmt->bind_param("i", $postID);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();

    if ($post) {
        // Allow if admin OR owner
        if ($admin == 1 || $post['userID'] == $userID) {
            $deleteStmt = $conn->prepare("DELETE FROM posts WHERE postID = ?");
            $deleteStmt->bind_param("i", $postID);
            $deleteStmt->execute();
        }
    }
}

header("Location: Chatpage.php");
exit;
?>