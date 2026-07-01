<?php

$db_Name = "student_project";
$db_user = "root";
$db_pass = "";
$db_ser = "localhost";

$conn = "";
$conn = mysqli_connect($db_ser, $db_user, $db_pass, $db_Name);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}


?>