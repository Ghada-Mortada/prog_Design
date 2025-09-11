<?php
require "connect.php";
$id = $_POST['Nmsg_id'];

$update_msg = $connect -> query("UPDATE messages SET status = 1 WHERE id = '$id'");

if($update_msg){
    $select_msg = $connect -> query("SELECT * FROM messages WHERE status = 0");
    echo $select_msg -> num_rows;
}

