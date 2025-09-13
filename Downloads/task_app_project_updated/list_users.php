<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "task_app";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, email FROM users ORDER BY id ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<ol>"; // ordered list
    while($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row["name"]) . " (" . $row["email"] . ")</li>";
    }
    echo "</ol>";
} else {
    echo "No users found.";
}
$conn->close();
?>