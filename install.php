<?php
$servername = "localhost";
$username = "root";
$password = "root";

$conn=new PDO("mysql:host=$servername", $username, $password);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunches";
$conn->exec($sql);
echo "Database created successfully<br>";
$sql = "USE lunches";
$conn->exec($sql);
echo "Using database lunches<br>";
$stmt = $conn->prepare("DROP TABLE IF EXISTS tblusers;
CREATE TABLE tblusers
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename VARCHAR(20) NOT NULL,
Surname VARCHAR(20) NOT NULL,
Password VARCHAR(200) NOT NULL,
Year INT(2) NOT NULL,
House VARCHAR(20) NOT NULL,
Balance DECIMAL(5,2) NOT NULL,
Role TINYINT(1) NOT NULL,
Username VARCHAR(20) NOT NULL); 
");
$stmt->execute();
echo("tblusers made<br>");

$stmt = $conn->prepare("INSERT INTO tblusers
(UserID,Forename,Surname,Password,Year,House,Balance,Role,Username)
VALUES
(NULL,'Orlando','Bowers','regyreg',12,'Laxton',500,0,'Bowers.O'),
(NULL,'Clara','Phillips','jegpharg',12,'Wyatt',500,0,'Phillips.C'),
(NULL,'Johnny','Rider','hgieurgh',12,'Sidney',500,0,'Rider.J');
");
$stmt->execute();

$stmt= $conn->prepare("DROP TABLE IF EXISTS tblfood;
CREATE TABLE tblfood
(FoodID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Name VARCHAR(40) NOT NULL,
Description VARCHAR(200) NOT NULL,
Category TINYINT(2) NOT NULL,
Price DECIMAL (5,2) NOT NULL);
");
$stmt->execute();
echo("tblfood made<br>");

$stmt = $conn->prepare("INSERT INTO tblfood
(FoodID, Name, Description, Category, Price)
VALUES
(NULL, 'Pizza', 'Edible', 0, 5),
(NULL, 'Pineapple', 'Edible', 1, 2),
(NULL, 'Water', 'Edible', 2, 1);
");
$stmt->execute();

$stmt= $conn->prepare("DROP TABLE IF EXISTS tblorder;
CREATE TABLE tblorder
(OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
UserID INT(4) NOT NULL,
Dateplaced DATETIME NOT NULL,
Status VARCHAR(20));
");
$stmt->execute();
echo("tblorder made<br>");

$stmt= $conn->prepare("DROP TABLE IF EXISTS tblbasket;
CREATE TABLE tblbasket
(OrderID INT(4) NOT NULL,
FoodID INT(4) NOT NULL,
Quantity INT(4) DEFAULT 1,
PRIMARY KEY(OrderID,FoodID));
");
$stmt->execute();
echo("tblbasket made<br>");

?>