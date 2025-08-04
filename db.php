<?php
@session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "register";

$db = new mysqli($host, $user, $password, $dbname);

if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}