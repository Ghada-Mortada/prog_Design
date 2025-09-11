<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    require "../connect.php";

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $priv = $_POST['priv'];

$password_hash = password_hash($password,PASSWORD_DEFAULT);

$update_user = $connect -> query("UPDATE users SET name='$name',email='$email',password='$password_hash',
address='$address',phone='$phone',gender='$gender',priv='$priv' WHERE id = '$id' ");

if($update_user){
    header ("location:../../users.php?alert=user edit successfully");

}












































































}