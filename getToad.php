<?php
include 'db_connect.php';

$q = intval($_GET['q']);

$sql = "SELECT name, location, toxicity, description FROM toad";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table><tr><th>Name</th><th>Location</th><th>Toxicity</th><th>Description</th></tr>";
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["name"]. "</td><td>" . $row["location"]. "</td><td>" . $row["toxicity"]. "</td><td>" . $row["description"]. "</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>