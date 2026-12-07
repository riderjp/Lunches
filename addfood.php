<?php
include_once("connection.php");
print_r($_POST);
echo("<br>");
if($_POST["category"]=="main"){
    $category=0;
}elseif($_POST["category"]=="side"){
    $category=1;
}else{
    $category=2;
}; 
$code=$_POST["name"].".".$_POST["category"];
echo($category."<br>");
$stmt = $conn->prepare("INSERT INTO tblfood
(FoodID, Name, Description, Category, Price)
VALUES
(NULL, :name, :description, :category, :price);
");
$stmt->bindParam(":name",$_POST["name"]);
$stmt->bindParam(":description",$_POST["description"]);
$stmt->bindParam(":category",$category);  
$stmt->bindParam(":price",$_POST["price"]);
$stmt->execute();
echo("R");
?>