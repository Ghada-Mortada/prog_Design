<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
require "../connect.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$priv = $_POST['priv'];

$password_hash = password_hash($password,PASSWORD_DEFAULT);


$insert_user = $connect -> query("INSERT INTO users 
(name,email,password,address,phone,gender,priv) 
VALUES 
('$name','$email','$password_hash','$address','$phone','$gender','$priv')");

if($insert_user){
    header("location:../../users.php?alert=user add successfully");
}
}