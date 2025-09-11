<?php


require "../connect.php";

$id = $_GET['id'];
$delete_user = $connect -> query("DELETE FROM users WHERE id = '$id'");

if($delete_user){

    header("location:../../users.php");

}