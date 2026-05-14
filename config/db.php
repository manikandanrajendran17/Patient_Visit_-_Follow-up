<?php

$conn = mysqli_connect(
    "localhost:3307",
    "root",
    "",
    "healthcare_db"
);

if(!$conn){
    die("Connection Failed");
}

?>