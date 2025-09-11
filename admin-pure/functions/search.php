<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){

    require "connect.php";
$search = $_POST['Xsearch'];

$select_course = $connect -> query("SELECT * FROM courses WHERE name LIKE '%$search%' ");

foreach($select_course as $row_course){

    echo "<a href='videos.php?id=".$row_course["id"]."' class='data_search'>
    <option>".$row_course['name']."</option></a>";

}

}