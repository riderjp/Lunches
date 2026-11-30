<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname="Lunches"
try{
    $conn=new PDO("mysql:host=$servername", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo("connected ok");
}
catch (PDOExecption $e)
{
    echo("Connection failed ".$e->getMessage()."<br>");
}
?>