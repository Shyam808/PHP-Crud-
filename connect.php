<?php
$host = 'localhost';
$user = 'root';
$password = 'sp@1245';
$dbname = 'dm';


$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die(''. $conn->connect_error);
}else{
    echo 'Database connected.!';
}
?>  