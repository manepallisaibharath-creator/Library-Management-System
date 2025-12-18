<?php 
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="index-bg">
    <center>
        <h1>Library Dashboard</h1><br><br><br>
        <nav>
            <table>
                <th><a href="available_books.php" class="btn">Available Books</a></th>
                <th><a href="library_users.php" class="btn">Library Users</a></th>
                <th><a href="search_books.php" class="btn">Search Books</a></th>
            </table><br>
            <table>
                <th><a href="add_book.php" class="btn">Add Book</a></th>
                <th><a href="add_user.php" class="btn">Add User</a></th>
                <th><a href="issue_book.php" class="btn">Issue Book</a></th>
                <th><a href="return_book.php" class="btn">Return Book</a></th>
            </table>
        </nav>
    </center>
</body>
</html>