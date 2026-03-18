<?php
$conn = new mysqli("localhost", "root", "", "taskapp");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>