<?php
include_once("connection.php");
print_r($_POST);
echo("<br>");
#role=0 for students and 1 for kitchen
if($_POST["role"]=="student"){
    $role=0;
}else{
    $role=1;
}; 
$username=$_POST["surname"].".".$_POST["forename"][0];
echo($role."<br>");
echo($username."<br>");
$stmt = $conn->prepare("INSERT INTO tblusers
(UserID,Forename,Surname,Password,Year,House,Balance,Role,Username)
VALUES
(NULL,:forename,:surname,:password,:year,:house,:balance,:role,:username);
");
$stmt->bindParam(":forename",$_POST["forename"]);
$stmt->bindParam(":surname",$_POST["surname"]);
$stmt->bindParam(":password",$_POST["password"]);
$stmt->bindParam(":year",$_POST["yeargroup"]);
$stmt->bindParam(":house",$_POST["house"]);
$stmt->bindParam(":balance",$_POST["balance"]);
$stmt->bindParam(":role",$role);
$stmt->bindParam(":username",$username);    
$stmt->execute();
?>