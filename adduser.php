<?php
include_once("connection.php");
print_r($_POST);
$stmt = $conn->prepare("INSERT INTO tbluser
(UserID,Forname,Surname,Password,Year,House,Balance,Role,Username)
VALUES
(NULL,:forename,:surname,:password,:year,:house,:balance,:role,:username);
");
$stmt->bindParam(":forename",$_POST["forename"]);
$stmt->bindParam(":surname",$_POST["surname"]);
$stmt->bindParam(":password",$_POST["password"]);
$stmt->bindParam(":year",$_POST["year"]);
$stmt->bindParam(":house",$_POST["house"]);
$stmt->bindParam(":balance",$_POST["balance"]);
$stmt->bindParam(":role",$username);
$stmt->bindParam(":username",$role);
$stmt->execute();
?>