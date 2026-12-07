<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "Registration"
);
//check connection
if ($conn->connect_error){
    die
}