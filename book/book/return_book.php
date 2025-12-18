<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trans_id = $_POST['trans_id'];  // Assume transaction ID from user input or dropdown
    $return_date = date('Y-m-d');

    // Get transaction details
    $sql = "SELECT * FROM transactions t JOIN books b ON t.book_id = b.id WHERE t.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $trans_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $days_overdue = (strtotime($return_date) - strtotime($row['due_date'])) / (60*60*24);
        $fine = max(0, $days_overdue) * 1.00;  // $1 per day

        // Update transaction
        $update_sql = "UPDATE transactions SET return_date = ?, fine = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sdi", $return_date, $fine, $trans_id);
        $update_stmt->execute();

        // Update book stock
        $book_update = "UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?";
        $book_stmt = $conn->prepare($book_update);
        $book_stmt->bind_param("i", $row['book_id']);
        $book_stmt->execute();
    }
    header("Location: index.php");
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <center>
        <h1>Return Book</h1>
        <form method="post">
            Transaction ID: <input type="number" name="trans_id" required><br><br>
            <input type="submit" value="Return Book"><br><br>
        </form>
        <a href="index.php">Back</a>
    </center>
</body>
</html>