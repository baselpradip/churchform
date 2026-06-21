<?php 
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "form"
);
if(!$conn){
    die("Database connection failed.");
}

?>