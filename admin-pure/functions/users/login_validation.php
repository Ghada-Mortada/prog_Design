<?php

session_start();

if($_SERVER['REQUEST_METHOD'] == "POST"){

require "../connect.php";

$email = $_POST['email'];

$password = $_POST['password'];

$select_user = $connect -> query ("SELECT * FROM users WHERE email = '$email'");

$user_details = $select_user -> fetch_assoc();



$password_mysql = $user_details['password'];

$id = $user_details['id'];

$count = $select_user -> num_rows;

if($count > 0){

    if(password_verify($password,$password_mysql)){

        $_SESSION['login'] = $id;
        header("location:../../index.php");

        if($user_details['priv'] == 2){
            header("location:http://localhost/progDesign_project/progDesign/index.php");
        }

      

    }else{
    header("location:../../login.php?alert=password incorrect");

    }


}else{
    header("location:../../login.php?alert=Email incorrect");
}




}