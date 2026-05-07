<?php
session_start();
include("connection.php");
include("functions.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $score = $data["score"];
    $userID = $_SESSION["userID"];
    $date = date("Y-m-d");

    // DEBUG - remove these after fixing
    error_log("Score received: " . $score);
    error_log("UserID: " . $userID);
    error_log("Data received: " . print_r($data, true));

    $sql = "SELECT ScoreQT FROM ScoreLog WHERE UserID = '$userID' AND gameID = '2'";
    $result = $conn->query($sql);

    // DEBUG
    error_log("num_rows: " . $result->num_rows);
    error_log("SQL error if any: " . $conn->error);

    if ($result->num_rows == 0) {
        $sql = "INSERT INTO ScoreLog VALUES (null, 2, '$score', '$date', '$userID')";
        $conn->query($sql);

        // DEBUG
        error_log("INSERT attempted. Error: " . $conn->error);
        error_log("Rows affected: " . $conn->affected_rows);

        $highScore = $score;
    } else {
        $row = $result->fetch_assoc();
        $highScore = $row["ScoreQT"];

        if ($score > $highScore) {
            $sql = "UPDATE ScoreLog SET ScoreQT = '$score' WHERE UserID = '$userID' AND gameID = '2'";
            $conn->query($sql);

            // DEBUG
            error_log("UPDATE attempted. Error: " . $conn->error);

            $highScore = $score;
        }
    }

    header("Content-Type: application/json");
    echo json_encode([
        "highScore" => $highScore,
        "debug" => [
            "score" => $score,
            "userID" => $userID,
            "rowsFound" => $result->num_rows,
            "dbError" => $conn->error
        ]
    ]);
}
?>