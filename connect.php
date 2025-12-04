<?php
$host = "localhost";
$username = "balangitao_user";
$password = "Balangtao1234!";
$database = "balangitao_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Error in connection" . mysqli_connect_error());
}
else{
    // echo "Connection successfull";
}

?>