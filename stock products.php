<?php
include_once 'cart.html';


$host = "localhost";
$user = "root";
$pass = "";
$db = "ecomerce"; // ndryshoje me emrin e databazës tënde

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// tani mund të përdorësh $conn për query

?>
