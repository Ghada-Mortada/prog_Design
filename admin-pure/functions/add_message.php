<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){

    require "connect.php";

$name = $_POST['N_name'];
$email = $_POST['N_email'];
$subject = $_POST['N_subject'];
$message = $_POST['N_message'];

$insert_message = $connect -> query("INSERT INTO messages 
(name,email,subject,message,status) 
VALUES 
('$name','$email','$subject','$message',0)");


if($insert_message){
    echo "<div class='alert alert-info'>message sent successfully</div>";
}


}