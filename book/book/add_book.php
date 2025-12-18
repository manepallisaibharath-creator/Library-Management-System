<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $genre = $_POST['genre'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, isbn, genre, quantity, available_quantity) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $title, $author, $isbn, $genre, $quantity, $quantity);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Book</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<center>
<h1>Add New Book</h1>
<form method="post">
    Title: <input type="text" name="title" required><br><br>
    Author: <input type="text" name="author" required><br><br>
    ISBN: <input type="text" name="isbn" required><br><br>
    Genre: <input type="text" name="genre"><br><br>
    Quantity: <input type="number" name="quantity" value="1" min="1"><br><br>
    <input type="submit" value="Add Book"><br><br>
</form>
<a href="index.php">Back</a>
</center>
</body></html>