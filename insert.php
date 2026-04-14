<?php
$con = mysqli_connect("localhost","root","","babycare");

if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $sql = "INSERT INTO users(name, mob, message) VALUES ('$name','$phone','$message')";

    if(mysqli_query($con, $sql)){
     
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?success=1");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}

mysqli_close($con);
?>