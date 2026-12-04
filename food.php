<!DOCTYPE HTML>
<html>
<head>          
    <title>Packed lunch ordering system</title>
</head>

<body>
    <h1>Add Food</h1>
    <form action="addfood.php" method="post">
        Name: <input type="text" name="name"><br>
        Description: <input type="text" name="description"><br> 
        Category:
        <input type="radio" name="category" value="main" checked> Main
        <input type="radio" name="category" value="side" checked> Side
        <input type="radio" name="category" value="drink"> Drink<br>
        Price: <input type="number" name="price"><br>
        <input type="submit" value="Add Food">
    </form>
</body>
</html>