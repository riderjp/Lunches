<?php
include_once("connection.php");
print_r($_POST);
$code=$_POST["name"].".".$_POST["category"];
echo($code);
$stmt = $conn->prepare("INSERT INTO tblusers
(Name,Description,Price,Category,Code)
VALUES
(name,:description,:price,:category,:code);
");
$stmt->bindParam(":name",$_POST["name"]);
$stmt->bindParam(":description",$_POST["description"]);
$stmt->bindParam(":price",$_POST["price"]);
$stmt->bindParam(":category",$_POST["category"]);
$stmt->bindParam(":code",$code);    
$stmt->execute();
?>