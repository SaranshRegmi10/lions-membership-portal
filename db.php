<?php
// Prevent direct access to this file
if (count(get_included_files()) == 1) exit("Direct access not permitted.");

$conn = new mysqli("localhost", "root", "", "lions_membership");

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>