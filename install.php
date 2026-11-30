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
$stmt = $conn->prepare("DROP TABLE IF EXISTS tblusers; DROP TABLE IF EXISTS tbluser;
CREATE TABLE tbluser
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename VARCHAR(20) NOT NULL, 
Surname VARCHAR(20) NOT NULL, 
Password VARCHAR(200) NOT NULL, 
Year int(2) NOT NULL,
House VARCHAR(20) NOT NULL,  
Balance DECIMAL(5,2) NOT NULL, 
Role TINYINT(1) NOT NULL, 
Username VARCHAR(20) NOT NULL);
");
$stmt->execute();
echo("tbluser made<br>");

$stmt = $conn->prepare("DROP TABLE IF EXISTS tblitems; DROP TABLE IF EXISTS tblitem;
CREATE TABLE tblitem
(ItemID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Name VARCHAR(20) NOT NULL, 
Description VARCHAR(40) NOT NULL,  
Category VARCHAR(20) NOT NULL,  
Price DECIMAL(15,2) NOT NULL); 
");
$stmt->execute();
echo("tblitem made<br>");

$stmt = $conn->prepare("DROP TABLE IF EXISTS tblorder;
CREATE TABLE tblorder
(OrderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
UserID INT(4) NOT NULL, 
Dateplaced DATETIME NOT NULL,  
Status VARCHAR(20)); 
");
$stmt->execute();
echo("tblorder made<br>");

$stmt = $conn->prepare("DROP TABLE IF EXISTS tblbasket;
CREATE TABLE tblbasket
(OrderID INT(4) NOT NULL,
ItemID INT(4) NOT NULL, 
Quantity INT(4) DEFAULT 1,  
PRIMARY KEY(OrdersID,ItemID)); 
");
$stmt->execute();
echo("tblbasket made<br>");
?>