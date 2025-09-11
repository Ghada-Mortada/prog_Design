<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){
    require "../connect.php";

    $id = $_POST['id'];
    $name = $_POST['name'];
    $title = $_POST['title'];
    $instructor = $_POST['instructor'];
    $videos = $_POST['videos'];
    $description = $_POST['description'];
    $count = $_POST['count'];
    $category = $_POST['category'];

   
$update_course = $connect -> query("UPDATE courses SET name='$name',title='$title',
instructor='$instructor',videos='$videos',description='$description',
count='$count',category='$category' WHERE id = '$id' ");


if($update_course){
    header("location:../../courses.php");
}
}