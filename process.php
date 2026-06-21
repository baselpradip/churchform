<?php
include 'db.php';
$name = $_POST['name'];
$number = $_POST['number'];
$email = $_POST['email'];
$message = $_POST['message'];

//dynamic sql query banako
$sql = "INSERT INTO users(name,number,email,message)
VALUES('$name', '$number', '$email', '$message')";

//query chalaune / query execute garne
if(mysqli_query($conn,$sql)){
    echo "Successfully Saved.";
}
else{
    echo "Error";
}


?> 