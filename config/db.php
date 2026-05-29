<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "task3_db"
);

if($conn->connect_error){

    die("Connection Failed");

}

?>