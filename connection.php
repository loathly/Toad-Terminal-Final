<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "Tm918821!";
$dbname = "toadterminal";

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}