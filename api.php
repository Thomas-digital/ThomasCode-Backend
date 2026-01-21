<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// 1. Check if we want a SPECIFIC Project (Detail View)
if (isset($_GET['project_id'])) {
    $id = $conn->real_escape_string($_GET['project_id']);
    // Fetch EVERYTHING including the long_description
    $sql = "SELECT * FROM projects WHERE id = '$id'";
    $result = $conn->query($sql);
    echo json_encode($result->fetch_assoc());
} 
// 2. Check if we want INSIGHTS
elseif (isset($_GET['type']) && $_GET['type'] == 'insights') {
    $sql = "SELECT * FROM insights ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}
// 3. Otherwise, return the Project LIST (Summary only)
// 3. Otherwise, return the Project LIST
else {
    // CHANGE: Select * (ALL columns) so we get 'long_description'
    $sql = "SELECT * FROM projects";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()) $data[] = $row;
    echo json_encode($data);
}

$conn->close();
?>