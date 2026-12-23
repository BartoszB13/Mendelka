<?php

$serverName = "localhost";
$username = "root";
$password = "";
$dbname = "planner";

$db = new mysqli($serverName, $username, $password, $dbname);

if ($db->connect_error) {
  die("Connection failed: " . $db->connect_error);
}

?>