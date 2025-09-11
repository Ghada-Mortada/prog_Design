<?php
require "../connect.php";

$id = $_GET['id'];
$delete_course = $connect -> query("DELETE FROM courses WHERE id = '$id'");

if($delete_course){

    header("location:../../courses.php");

}