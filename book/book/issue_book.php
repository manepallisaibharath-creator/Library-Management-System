<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];
    $issue_date = date('Y-m-d');
    $due_date = date('Y-m-d', strtotime('+14 days'));  // 2-week loan

    // Check availability
    $check_sql = "SELECT available_quantity FROM books WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $book_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();
    if ($row['available_quantity'] > 0) {
        // Update book stock
        $update_sql = "UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $book_id);
        $update_stmt->execute();

        // Insert transaction
        $trans_sql = "INSERT INTO transactions (user_id, book_id, issue_date, due_date) VALUES (?, ?, ?, ?)";
        $trans_stmt = $conn->prepare($trans_sql);
        $trans_stmt->bind_param("iiss", $user_id, $book_id, $issue_date, $due_date);
        $trans_stmt->execute();
        $trans_stmt->close();
    }
    header("Location: index.php");
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Issue Book</h1>
        <form method="post">
            User ID: <input type="number" name="user_id" required><br><br>
            Book ID: <input type="number" name="book_id" required><br><br>
            <input type="submit" value="Issue Book">
        </form>
        <a href="index.php">Back</a>
    </center>
</body>
</html>