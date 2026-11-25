<?php
$conn = new mysqli("localhost", "root","","library_management");
if(! $conn){
    echo"Database not Connected";
}
?>