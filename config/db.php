<?php
$host="localhost";
$user="root";
$password="";
$database="cookeasy";

$conn=mysqli_connect($host,$user,$password,$database);
if(!$conn){
    echo "Error Occured ".mysqli_error($conn);
    exit();
}
?>