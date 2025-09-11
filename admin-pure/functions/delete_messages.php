<?php
require "connect.php";

$id = $_GET['id'];
$delete_message = $connect -> query("DELETE FROM messages WHERE id = '$id'");

if($delete_message){
    header("location:../messages.php");
}