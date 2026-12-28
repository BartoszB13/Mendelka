<?php

$serverName = "localhost";
$username = "root";
$password = "";
$dbname = "planner";

$db = new mysqli($serverName, $username, $password, $dbname);

$db->set_charset('utf8mb4');

if ($db->connect_error) {
  die("Connection failed: " . $db->connect_error);
}

?>