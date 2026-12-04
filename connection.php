<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname="Lunches";
try
{
    $conn=new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo("connected ok");
}
catch (PDOException $e)
{
    echo("Connection failed ".$e->getMessage()."<br>");
}
?>