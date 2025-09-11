<?php

if($_SERVER['REQUEST_METHOD'] == "POST" ){
    require "../connect.php";

    $name = $_POST['name'];
    $title = $_POST['title'];
    $instructor = $_POST['instructor'];
    $videos = $_POST['videos'];
    $description = $_POST['description'];
    $count = $_POST['count'];
    $category = $_POST['category'];

    $insert_course = $connect -> query("INSERT INTO courses 
    (name,title,instructor,videos,description,count,category) 
    VALUES 
    ('$name','$title','$instructor','$videos','$description','
    $count','$category')");


if($insert_course){
    header("location:../../courses.php");
}
}